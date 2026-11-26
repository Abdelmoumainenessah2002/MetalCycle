<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('Equipement', 'capacite_max')) {
            Schema::table('Equipement', function (Blueprint $table) {
                $table->decimal('capacite_max', 12, 2)->nullable()->after('numero_serie');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('Equipement', 'capacite_max')) {
            Schema::table('Equipement', function (Blueprint $table) {
                $table->dropColumn('capacite_max');
            });
        }
    }
};
