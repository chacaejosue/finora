<?php

namespace App\Services;

use App\Models\MovimientoCaja;
use App\Models\SesionCaja;
use Illuminate\Database\Eloquent\Model;

class CajaService
{
    public function obtenerSesionAbierta(): ?SesionCaja
    {
        return SesionCaja::where('estado', 'ABIERTA')->latest('id')->first();
    }

    /**
     * Registra un movimiento en la sesión de caja abierta (si existe una activa).
     */
    public function registrarMovimientoOperativo(
        string $tipo,
        string $origen,
        string $metodo,
        float $monto,
        string $concepto,
        ?Model $referencia = null,
        ?int $usuarioId = null
    ): ?MovimientoCaja {
        $sesion = $this->obtenerSesionAbierta();
        if (! $sesion || $monto <= 0) {
            return null;
        }

        return MovimientoCaja::create([
            'sesion_caja_id' => $sesion->id,
            'usuario_id' => $usuarioId ?? auth()->id(),
            'tipo' => strtoupper($tipo),
            'origen' => strtoupper($origen),
            'metodo' => strtoupper($metodo ?: 'EFECTIVO'),
            'monto' => round($monto, 2),
            'concepto' => $concepto,
            'referencia_type' => $referencia ? $referencia::class : null,
            'referencia_id' => $referencia?->getKey(),
            'fecha' => now(),
        ]);
    }
}
