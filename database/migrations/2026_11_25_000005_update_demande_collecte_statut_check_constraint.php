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
        DB::statement("
            IF EXISTS (
                SELECT 1 FROM sys.check_constraints
                WHERE name = 'CK_DemandeCollecte_Statut'
                  AND parent_object_id = OBJECT_ID('DemandeCollecte')
            )
            BEGIN
                ALTER TABLE DemandeCollecte DROP CONSTRAINT CK_DemandeCollecte_Statut;
            END
        ");

        DB::statement("
            ALTER TABLE DemandeCollecte
            ADD CONSTRAINT CK_DemandeCollecte_Statut CHECK (
                statut IN ('En attente', 'Validée', 'Partiellement planifiée', 'Planifiée', 'Traitée', 'Refusée', 'Annulée')
            );
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            IF EXISTS (
                SELECT 1 FROM sys.check_constraints
                WHERE name = 'CK_DemandeCollecte_Statut'
                  AND parent_object_id = OBJECT_ID('DemandeCollecte')
            )
            BEGIN
                ALTER TABLE DemandeCollecte DROP CONSTRAINT CK_DemandeCollecte_Statut;
            END
        ");

        DB::statement("
            ALTER TABLE DemandeCollecte
            ADD CONSTRAINT CK_DemandeCollecte_Statut CHECK (
                statut IN ('En attente', 'Validée', 'Planifiée', 'Traitée', 'Refusée', 'Annulée')
            );
        ");
    }
};
