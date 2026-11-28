<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodos_contables', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('anio');
            $table->unsignedTinyInteger('mes'); // 1..12
            $table->string('estado', 20)->default('ABIERTO'); // ABIERTO, CERRADO
            $table->foreignId('cerrado_por_usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->dateTime('fecha_cierre')->nullable();
            $table->timestamps();

            $table->unique(['anio', 'mes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_contables');
    }
};
