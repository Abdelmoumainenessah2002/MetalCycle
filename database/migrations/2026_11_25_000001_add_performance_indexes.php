<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $indexes = [
            ['table' => 'ReceptionDetail', 'name' => 'IX_ReceptionDetail_Reception', 'columns' => 'reception_id'],
            ['table' => 'DemandeCollecte', 'name' => 'IX_DemandeCollecte_Statut_Materiau', 'columns' => 'statut, materiau_id'],
            ['table' => 'MissionCollecte', 'name' => 'IX_MissionCollecte_Statut', 'columns' => 'statut'],
            ['table' => 'Reception', 'name' => 'IX_Reception_Statut_DateValidation', 'columns' => 'statut, date_validation'],
            ['table' => 'Utilisateur', 'name' => 'IX_Utilisateur_Profile', 'columns' => 'profile_id'],
        ];

        foreach ($indexes as $idx) {
            DB::statement("
                IF NOT EXISTS (
                    SELECT 1 FROM sys.indexes
                    WHERE name = '{$idx['name']}'
                      AND object_id = OBJECT_ID('{$idx['table']}')
                )
                BEGIN
                    CREATE NONCLUSTERED INDEX {$idx['name']} ON {$idx['table']} ({$idx['columns']});
                END
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = [
            ['table' => 'ReceptionDetail', 'name' => 'IX_ReceptionDetail_Reception'],
            ['table' => 'DemandeCollecte', 'name' => 'IX_DemandeCollecte_Statut_Materiau'],
            ['table' => 'MissionCollecte', 'name' => 'IX_MissionCollecte_Statut'],
            ['table' => 'Reception', 'name' => 'IX_Reception_Statut_DateValidation'],
            ['table' => 'Utilisateur', 'name' => 'IX_Utilisateur_Profile'],
        ];

        foreach ($indexes as $idx) {
            DB::statement("
                IF EXISTS (
                    SELECT 1 FROM sys.indexes
                    WHERE name = '{$idx['name']}'
                      AND object_id = OBJECT_ID('{$idx['table']}')
                )
                BEGIN
                    DROP INDEX {$idx['name']} ON {$idx['table']};
                END
            ");
        }
    }
};
