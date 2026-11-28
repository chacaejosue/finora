<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_apertura_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('usuario_cierre_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->dateTime('fecha_apertura');
            $table->decimal('monto_apertura', 12, 2)->default(0);
            $table->dateTime('fecha_cierre')->nullable();
            $table->decimal('monto_esperado_efectivo', 12, 2)->nullable();
            $table->decimal('monto_real_efectivo', 12, 2)->nullable();
            $table->decimal('diferencia', 12, 2)->nullable();
            $table->string('estado', 20)->default('ABIERTA')->index(); // ABIERTA, CERRADA
            $table->text('observacion_apertura')->nullable();
            $table->text('observacion_cierre')->nullable();
            $table->foreignId('asiento_cierre_id')->nullable()->constrained('asientos')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_caja');
    }
};
