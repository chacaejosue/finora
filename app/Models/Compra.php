<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Compra extends Model
{
    protected $table = 'compras';

    protected $fillable = [
        'proveedor_id',
        'registrado_por_usuario_id',
        'fecha_solicitud',
        'fecha_recepcion',
        'fecha_vencimiento_pago',
        'pagada_en',
        'metodo_pago_cancelacion',
        'forma_pago',
        'metodo_pago',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'datetime',
            'fecha_recepcion' => 'datetime',
            'fecha_vencimiento_pago' => 'date',
            'pagada_en' => 'datetime',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'registrado_por_usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }

    public function asientos(): MorphMany
    {
        return $this->morphMany(Asiento::class, 'contabilizable');
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->detalles->sum(fn ($d) => $d->cantidad * $d->costo_unitario);
    }

    public function estaPendientePago(): bool
    {
        return $this->forma_pago === 'CREDITO'
            && $this->estado === 'RECIBIDA'
            && $this->pagada_en === null;
    }
}
