<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Evita re-notificar al Supervisor cada día por el mismo curso sin esquema de
 * evaluación (AlertarCursosSinEsquema se ejecuta a diario).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->boolean('alerta_esquema_enviada')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn('alerta_esquema_enviada');
        });
    }
};
