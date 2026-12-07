<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaContable extends Model
{
    protected $table = 'cuentas_contables';

    protected $fillable = [
        'codigo',
        'nombre',
        'nivel',
        'tipo',
        'naturaleza',
        'padre_id',
        'permite_movimiento',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'nivel' => 'integer',
            'permite_movimiento' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'padre_id');
    }

    public function hijos(): HasMany
    {
        return $this->hasMany(self::class, 'padre_id')->orderBy('codigo');
    }

    public function detallesAsiento(): HasMany
    {
        return $this->hasMany(DetalleAsiento::class, 'cuenta_contable_id');
    }

    public function scopeActivo(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    public function scopeImputables(Builder $query): Builder
    {
        return $query->where('permite_movimiento', true)->where('activo', true);
    }

    public function scopePorTipo(Builder $query, string $tipo): Builder
    {
        return $query->where('tipo', $tipo);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->codigo} - {$this->nombre}";
    }

    /**
     * Calcula el saldo contable neto actual a partir de asientos aprobados.
     */
    public function getSaldoActualAttribute(): float
    {
        $totales = $this->detallesAsiento()
            ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
            ->where('asientos.estado', 'APROBADO')
            ->selectRaw('COALESCE(SUM(detalles_asiento.debe), 0) as total_debe, COALESCE(SUM(detalles_asiento.haber), 0) as total_haber')
            ->first();

        $debe = (float) ($totales->total_debe ?? 0);
        $haber = (float) ($totales->total_haber ?? 0);

        return $this->naturaleza === 'DEUDORA'
            ? round($debe - $haber, 2)
            : round($haber - $debe, 2);
    }
}
