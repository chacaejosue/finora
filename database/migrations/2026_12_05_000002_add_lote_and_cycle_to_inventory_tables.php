<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalle_compras', function (Blueprint $table) {
            $table->string('ciclo_natura', 30)->nullable()->after('costo_unitario');
        });

        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->foreignId('lote_inventario_id')->nullable()->after('producto_id')->constrained('lotes_inventario')->nullOnDelete();
            $table->index(['lote_inventario_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->dropForeign(['lote_inventario_id']);
            $table->dropIndex(['lote_inventario_id', 'fecha']);
            $table->dropColumn('lote_inventario_id');
        });

        Schema::table('detalle_compras', function (Blueprint $table) {
            $table->dropColumn('ciclo_natura');
        });
    }
};
