<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('detalle_compra_id')->nullable()->constrained('detalle_compras')->nullOnDelete();
            $table->string('ciclo_natura', 30)->nullable();
            $table->string('codigo_lote', 120);
            $table->string('tipo_lote', 20)->default('PROVEEDOR');
            $table->date('fecha_recepcion')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->unsignedInteger('cantidad_inicial')->default(0);
            $table->unsignedInteger('cantidad_disponible')->default(0);
            $table->decimal('costo_unitario', 12, 2)->default(0);
            $table->string('estado', 20)->default('DISPONIBLE')->index();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['producto_id', 'fecha_vencimiento']);
            $table->index(['ciclo_natura', 'estado']);
        });

        // Conserva el stock existente en un lote técnico cuando se incorpora
        // esta funcionalidad a una instalación que ya tenía movimientos.
        DB::table('productos')
            ->select('productos.id')
            ->selectSub(function ($query) {
                $query->from('movimientos_inventario')
                    ->selectRaw('COALESCE(SUM(cantidad), 0)')
                    ->whereColumn('movimientos_inventario.producto_id', 'productos.id');
            }, 'stock_actual')
            ->get()
            ->filter(fn ($producto): bool => (int) $producto->stock_actual > 0)
            ->each(function ($producto): void {
                DB::table('lotes_inventario')->insert([
                    'producto_id' => $producto->id,
                    'codigo_lote' => 'LOTE-INICIAL-'.str_pad((string) $producto->id, 5, '0', STR_PAD_LEFT),
                    'tipo_lote' => 'INTERNO',
                    'cantidad_inicial' => (int) $producto->stock_actual,
                    'cantidad_disponible' => (int) $producto->stock_actual,
                    'estado' => 'DISPONIBLE',
                    'observaciones' => 'Lote técnico creado para conservar existencias anteriores a la implementación de lotes.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes_inventario');
    }
};
