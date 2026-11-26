<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Support\Facades\DB;

class NumberingService
{
    private const COUNTER_TABLES = [
        'compteur_demande'   => 'DemandeCollecte',
        'compteur_mission'   => 'MissionCollecte',
        'compteur_reception' => 'Reception',
    ];

    /**
     * توليد الرقم التلقائي وقراءته من جدول parametres
     * النتيجة: 2026/00001
     */
    public static function generate(string $counterColumn): string
    {
        return DB::transaction(function () use ($counterColumn) {
            $param = Parametre::lockForUpdate()->first();

            if (!$param) {
                throw new \Exception("Le tableau 'parametres' est vide dans la base de données.");
            }

            $nextNumber = self::resolveNextSequence($param, $counterColumn);

            $param->$counterColumn = $nextNumber;
            $param->save();

            return self::formatNumero($param, $nextNumber);
        });
    }

    public static function preview(string $counterColumn): string
    {
        $param = Parametre::first();

        if (!$param) {
            return '';
        }

        $nextNumber = self::resolveNextSequence($param, $counterColumn);

        return self::formatNumero($param, $nextNumber);
    }

    /**
     * Synchronise le compteur si un numéro séquentiel est fourni manuellement.
     */
    public static function syncCounterFromNumero(string $counterColumn, string $numero): void
    {
        $param = Parametre::lockForUpdate()->first();
        if (!$param) {
            return;
        }

        $prefix = "{$param->annee}{$param->separateur}";
        if (!str_starts_with($numero, $prefix)) {
            return;
        }

        $suffix = substr($numero, strlen($prefix));
        if ($suffix !== '' && ctype_digit($suffix)) {
            $numVal = (int) $suffix;
            if ($numVal > (int) $param->$counterColumn) {
                $param->$counterColumn = $numVal;
                $param->save();
            }
        }
    }

    private static function resolveNextSequence(Parametre $param, string $counterColumn): int
    {
        $nextNumber = ((int) $param->$counterColumn) + 1;
        $table = self::COUNTER_TABLES[$counterColumn] ?? null;

        if (!$table) {
            return $nextNumber;
        }

        $prefix = "{$param->annee}{$param->separateur}";
        $existingNumeros = DB::table($table)
            ->whereNotNull('numero')
            ->where('numero', 'like', $prefix . '%')
            ->pluck('numero');

        $maxExisting = 0;
        $prefixLen = strlen($prefix);
        foreach ($existingNumeros as $existing) {
            $suffix = substr((string) $existing, $prefixLen);
            if ($suffix !== '' && ctype_digit($suffix)) {
                $val = (int) $suffix;
                if ($val > $maxExisting) {
                    $maxExisting = $val;
                }
            }
        }

        $nextNumber = max($nextNumber, $maxExisting + 1);

        while (DB::table($table)->where('numero', self::formatNumero($param, $nextNumber))->exists()) {
            $nextNumber++;
        }

        return $nextNumber;
    }

    private static function formatNumero(Parametre $param, int $number): string
    {
        $paddedNumber = str_pad((string) $number, (int) $param->longueur, '0', STR_PAD_LEFT);
        return "{$param->annee}{$param->separateur}{$paddedNumber}";
    }
}
