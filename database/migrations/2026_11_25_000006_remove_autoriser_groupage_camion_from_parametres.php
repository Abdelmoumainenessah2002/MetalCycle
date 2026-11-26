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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('parametres', 'autoriser_groupage_camion')) {
            Schema::table('parametres', function (Blueprint $table) {
                $table->boolean('autoriser_groupage_camion')->default(false);
            });
        }
    }
};
