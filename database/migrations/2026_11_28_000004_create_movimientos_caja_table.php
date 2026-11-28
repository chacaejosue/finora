<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_caja_id')->constrained('sesiones_caja')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('tipo', 30)->index(); // INGRESO, EGRESO
            $table->string('origen', 40)->default('MANUAL'); // VENTA, PAGO, COMPRA, MANUAL
            $table->string('metodo', 30)->default('EFECTIVO'); // EFECTIVO, QR, TRANSFERENCIA, etc.
            $table->decimal('monto', 12, 2);
            $table->string('concepto', 255);
            $table->nullableMorphs('referencia');
            $table->dateTime('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
    }
};
