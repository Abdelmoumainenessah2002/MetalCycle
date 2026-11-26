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
        // 1. MissionCollecte: drop standard UNIQUE constraint/index and create filtered unique index
        DB::statement("
            IF EXISTS (SELECT * FROM sys.key_constraints WHERE name = 'UQ_MissionCollecte_Numero' AND parent_object_id = OBJECT_ID('MissionCollecte'))
            BEGIN
                ALTER TABLE MissionCollecte DROP CONSTRAINT UQ_MissionCollecte_Numero;
            END
        ");

        DB::statement("
            IF EXISTS (SELECT * FROM sys.indexes WHERE name = 'UQ_MissionCollecte_Numero' AND object_id = OBJECT_ID('MissionCollecte'))
            BEGIN
                DROP INDEX UQ_MissionCollecte_Numero ON MissionCollecte;
            END
        ");

        DB::statement("
            IF NOT EXISTS (
                SELECT * FROM sys.indexes 
                WHERE name = 'UQ_MissionCollecte_Numero' 
                  AND object_id = OBJECT_ID('MissionCollecte') 
                  AND has_filter = 1
            )
            BEGIN
                CREATE UNIQUE NONCLUSTERED INDEX UQ_MissionCollecte_Numero ON MissionCollecte(numero) WHERE numero IS NOT NULL;
            END
        ");

        // 2. DemandeCollecte: ensure filtered unique index where numero IS NOT NULL
        DB::statement("
            IF EXISTS (SELECT * FROM sys.key_constraints WHERE name = 'UQ_DemandeCollecte_Numero' AND parent_object_id = OBJECT_ID('DemandeCollecte'))
            BEGIN
                ALTER TABLE DemandeCollecte DROP CONSTRAINT UQ_DemandeCollecte_Numero;
            END
        ");

        DB::statement("
            IF NOT EXISTS (
                SELECT * FROM sys.indexes 
                WHERE (name = 'UX_DemandeCollecte_Numero' OR name = 'UQ_DemandeCollecte_Numero')
                  AND object_id = OBJECT_ID('DemandeCollecte') 
                  AND has_filter = 1
            )
            BEGIN
                IF EXISTS (SELECT * FROM sys.indexes WHERE name = 'UX_DemandeCollecte_Numero' AND object_id = OBJECT_ID('DemandeCollecte'))
                    DROP INDEX UX_DemandeCollecte_Numero ON DemandeCollecte;
                CREATE UNIQUE NONCLUSTERED INDEX UX_DemandeCollecte_Numero ON DemandeCollecte(numero) WHERE numero IS NOT NULL;
            END
        ");

        // 3. Reception: ensure filtered unique index where numero IS NOT NULL
        DB::statement("
            IF EXISTS (SELECT * FROM sys.key_constraints WHERE name = 'UQ_Reception_Numero' AND parent_object_id = OBJECT_ID('Reception'))
            BEGIN
                ALTER TABLE Reception DROP CONSTRAINT UQ_Reception_Numero;
            END
        ");

        DB::statement("
            IF NOT EXISTS (
                SELECT * FROM sys.indexes 
                WHERE (name = 'UX_Reception_Numero_NotNull' OR name = 'UQ_Reception_Numero')
                  AND object_id = OBJECT_ID('Reception') 
                  AND has_filter = 1
            )
            BEGIN
                IF EXISTS (SELECT * FROM sys.indexes WHERE name = 'UX_Reception_Numero_NotNull' AND object_id = OBJECT_ID('Reception'))
                    DROP INDEX UX_Reception_Numero_NotNull ON Reception;
                CREATE UNIQUE NONCLUSTERED INDEX UX_Reception_Numero_NotNull ON Reception(numero) WHERE numero IS NOT NULL;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert MissionCollecte filtered index to standard unique constraint
        DB::statement("
            IF EXISTS (SELECT * FROM sys.indexes WHERE name = 'UQ_MissionCollecte_Numero' AND object_id = OBJECT_ID('MissionCollecte'))
            BEGIN
                DROP INDEX UQ_MissionCollecte_Numero ON MissionCollecte;
            END
        ");

        DB::statement("
            ALTER TABLE MissionCollecte ADD CONSTRAINT UQ_MissionCollecte_Numero UNIQUE (numero);
        ");
    }
};
