<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->date('fecha_vencimiento_pago')->nullable()->after('fecha_recepcion');
            $table->timestamp('pagada_en')->nullable()->after('fecha_vencimiento_pago');
            $table->string('metodo_pago_cancelacion', 30)->nullable()->after('pagada_en');
        });
    }

    public function down(): void
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_vencimiento_pago',
                'pagada_en',
                'metodo_pago_cancelacion',
            ]);
        });
    }
};
