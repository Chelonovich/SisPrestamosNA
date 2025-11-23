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
        // Para MySQL, cambiar el enum
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('disponible', 'prestado', 'en_mantenimiento', 'reservado') DEFAULT 'disponible'");
        }
        // Para SQLite y otras bases de datos, no se puede cambiar enum directamente
        // pero SQLite no tiene enum real, así que esto debería funcionar automáticamente
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE equipos MODIFY estado ENUM('disponible', 'prestado', 'en_mantenimiento') DEFAULT 'disponible'");
        }
    }
};
