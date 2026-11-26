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
        if (!Schema::hasColumn('MissionCollecteDemande', 'quantite_allouee')) {
            Schema::table('MissionCollecteDemande', function (Blueprint $table) {
                $table->decimal('quantite_allouee', 12, 2)->nullable();
            });
        }

        // Backfill historical pivot rows using each demand's quantite_estimee
        DB::statement("
            UPDATE mcd
            SET mcd.quantite_allouee = dc.quantite_estimee
            FROM MissionCollecteDemande mcd
            INNER JOIN DemandeCollecte dc ON dc.id = mcd.demande_collecte_id
            WHERE mcd.quantite_allouee IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('MissionCollecteDemande', 'quantite_allouee')) {
            Schema::table('MissionCollecteDemande', function (Blueprint $table) {
                $table->dropColumn('quantite_allouee');
            });
        }
    }
};
