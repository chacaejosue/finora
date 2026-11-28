<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_empresa', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_empresa', 20)->default('UNIPERSONAL'); // UNIPERSONAL, SRL, SA
            $table->string('razon_social', 150);
            $table->string('nit', 30);
            $table->string('ciudad', 100);
            $table->string('propietario_nombre', 150);
            $table->string('propietario_cargo', 150);
            $table->string('propietario_firma_path', 255)->nullable();
            $table->string('contador_nombre', 150);
            $table->string('contador_cargo', 150);
            $table->string('contador_firma_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_empresa');
    }
};
