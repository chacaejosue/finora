<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesionCaja extends Model
{
    protected $table = 'sesiones_caja';

    protected $fillable = [
        'usuario_apertura_id',
        'usuario_cierre_id',
        'fecha_apertura',
        'monto_apertura',
        'fecha_cierre',
        'monto_esperado_efectivo',
        'monto_real_efectivo',
        'diferencia',
        'estado',
        'observacion_apertura',
        'observacion_cierre',
        'asiento_cierre_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'monto_apertura' => 'decimal:2',
            'monto_esperado_efectivo' => 'decimal:2',
            'monto_real_efectivo' => 'decimal:2',
            'diferencia' => 'decimal:2',
        ];
    }

    public function usuarioApertura(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_apertura_id');
    }

    public function usuarioCierre(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_cierre_id');
    }

    public function asientoCierre(): BelongsTo
    {
        return $this->belongsTo(Asiento::class, 'asiento_cierre_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'sesion_caja_id')->orderByDesc('fecha')->orderByDesc('id');
    }

    public function calcularSaldoEsperadoEfectivo(): float
    {
        $ingresos = (float) $this->movimientos()
            ->where('tipo', 'INGRESO')
            ->where('metodo', 'EFECTIVO')
            ->sum('monto');

        $egresos = (float) $this->movimientos()
            ->where('tipo', 'EGRESO')
            ->where('metodo', 'EFECTIVO')
            ->sum('monto');

        return round((float) $this->monto_apertura + $ingresos - $egresos, 2);
    }
}
