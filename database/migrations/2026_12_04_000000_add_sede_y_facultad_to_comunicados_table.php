<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sede y facultad del comunicado (nullable = para todos, sin acotar). Permite
 * al Supervisor dirigir un aviso a una sola sede o facultad en vez de a toda
 * la plataforma.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunicados', function (Blueprint $table) {
            $table->foreignId('sede_id')->nullable()->constrained('sedes')->nullOnDelete();
            $table->foreignId('facultad_id')->nullable()->constrained('facultades')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('comunicados', function (Blueprint $table) {
            $table->dropConstrainedForeignId('facultad_id');
            $table->dropConstrainedForeignId('sede_id');
        });
    }
};
