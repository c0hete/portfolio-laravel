<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Campos de presentacion de los proyectos (solo agrega columnas, no toca datos):
 * - status_label: texto del estado en la tarjeta ("en produccion", "Energiza · 2023-2026"...).
 * - is_active: proyecto vigente (punto animado) o pasado (punto fijo).
 * - sort_order: orden de aparicion en /proyectos.
 * - codename: rotulo monoespaciado que reemplaza al logo cuando no hay imagen.
 * - section: grupo del indice (profesional, infraestructura, software, academico).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('section')->default('infraestructura')->after('logo');
            $table->string('status_label')->nullable()->after('section');
            $table->boolean('is_active')->default(true)->after('status_label');
            $table->unsignedSmallInteger('sort_order')->default(0)->after('is_active');
            $table->string('codename')->nullable()->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['section', 'status_label', 'is_active', 'sort_order', 'codename']);
        });
    }
};
