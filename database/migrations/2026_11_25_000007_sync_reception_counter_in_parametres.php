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
        $param = DB::table('parametres')->first();
        if (!$param) {
            return;
        }

        $prefix = "{$param->annee}{$param->separateur}";
        $tables = [
            'compteur_demande'   => 'DemandeCollecte',
            'compteur_mission'   => 'MissionCollecte',
            'compteur_reception' => 'Reception',
        ];

        $updates = [];
        foreach ($tables as $col => $table) {
            $maxSuffix = (int) $param->$col;
            $numeros = DB::table($table)
                ->whereNotNull('numero')
                ->where('numero', 'like', $prefix . '%')
                ->pluck('numero');

            $prefixLen = strlen($prefix);
            foreach ($numeros as $num) {
                $suffix = substr((string) $num, $prefixLen);
                if ($suffix !== '' && ctype_digit($suffix)) {
                    $val = (int) $suffix;
                    if ($val > $maxSuffix) {
                        $maxSuffix = $val;
                    }
                }
            }

            if ($maxSuffix > (int) $param->$col) {
                $updates[$col] = $maxSuffix;
            }
        }

        if (!empty($updates)) {
            DB::table('parametres')->where('id', $param->id)->update($updates);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Counter synchronization is non-destructive and does not require rollback.
    }
};
