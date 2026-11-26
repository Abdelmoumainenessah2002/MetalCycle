<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('parametres', 'autoriser_groupage_camion')) {
            Schema::table('parametres', function (Blueprint $table) {
                $table->boolean('autoriser_groupage_camion')->default(false);
            });
        }

        // Enregistrer la page Paramètres dans SystemPage et accorder les droits view/edit au profil SUPER_ADMIN
        $page = DB::table('SystemPage')->where('code', 'parametres')->first();
        if (!$page) {
            $pageId = DB::table('SystemPage')->insertGetId([
                'code'       => 'parametres',
                'nom'        => 'Paramètres Système',
                'created_at' => now(),
            ]);
        } else {
            $pageId = $page->id;
        }

        $adminProfiles = DB::table('Profile')->where('code', 'SUPER_ADMIN')->pluck('id');
        $actionIds = DB::table('SystemAction')->whereIn('code', ['view', 'edit'])->pluck('id');

        foreach ($adminProfiles as $profileId) {
            foreach ($actionIds as $actionId) {
                $exists = DB::table('Profile_Page_Action')
                    ->where('profile_id', $profileId)
                    ->where('page_id', $pageId)
                    ->where('action_id', $actionId)
                    ->exists();

                if (!$exists) {
                    DB::table('Profile_Page_Action')->insert([
                        'profile_id' => $profileId,
                        'page_id'    => $pageId,
                        'action_id'  => $actionId,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $page = DB::table('SystemPage')->where('code', 'parametres')->first();
        if ($page) {
            DB::table('Profile_Page_Action')->where('page_id', $page->id)->delete();
            DB::table('SystemPage')->where('id', $page->id)->delete();
        }

        if (Schema::hasColumn('parametres', 'autoriser_groupage_camion')) {
            Schema::table('parametres', function (Blueprint $table) {
                $table->dropColumn('autoriser_groupage_camion');
            });
        }
    }
};
