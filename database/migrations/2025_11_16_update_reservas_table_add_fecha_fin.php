<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Renombrar fecha_reserva a fecha_inicio y agregar fecha_fin
        Schema::table('reservas', function (Blueprint $table) {
            // Usar raw SQL para evitar problemas con Doctrine DBAL
            DB::statement('ALTER TABLE reservas CHANGE COLUMN fecha_reserva fecha_inicio DATETIME NOT NULL');
            $table->dateTime('fecha_fin')->nullable()->after('fecha_inicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropColumn('fecha_fin');
            DB::statement('ALTER TABLE reservas CHANGE COLUMN fecha_inicio fecha_reserva DATETIME NOT NULL');
        });
    }
};
