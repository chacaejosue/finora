<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoteInventario extends Model
{
    protected $table = 'lotes_inventario';

    protected $fillable = [
        'producto_id',
        'detalle_compra_id',
        'ciclo_natura',
        'codigo_lote',
        'tipo_lote',
        'fecha_recepcion',
        'fecha_vencimiento',
        'cantidad_inicial',
        'cantidad_disponible',
        'costo_unitario',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_recepcion' => 'date',
            'fecha_vencimiento' => 'date',
            'cantidad_inicial' => 'integer',
            'cantidad_disponible' => 'integer',
            'costo_unitario' => 'decimal:2',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function detalleCompra(): BelongsTo
    {
        return $this->belongsTo(DetalleCompra::class);
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'lote_inventario_id');
    }

    public function getEtiquetaVencimientoAttribute(): string
    {
        if (! $this->fecha_vencimiento) {
            return 'No informada';
        }

        return $this->fecha_vencimiento->format('d/m/Y');
    }

    public function getAlertaVencimientoAttribute(): ?string
    {
        if (! $this->fecha_vencimiento) {
            return null;
        }

        $dias = now()->startOfDay()->diffInDays($this->fecha_vencimiento, false);

        return $dias < 0 ? 'VENCIDO' : ($dias <= 30 ? 'VENCE PRONTO' : ($dias <= 90 ? 'PRÓXIMO A VENCER' : null));
    }
}
