<?php

namespace App\Support;

class EstadoLabel
{
    private const MAPA = [
        'PENDIENTE_ABASTECIMIENTO' => 'Pendiente de abastecimiento',
        'LISTO_ENTREGA' => 'Listo para entrega',
        'PENDIENTE' => 'Pendiente',
        'RESERVADO' => 'Reservado',
        'COMPLETADO' => 'Completado',
        'CANCELADO' => 'Cancelado',
        'CANCELADA' => 'Cancelada',
        'BORRADOR' => 'Borrador',
        'SOLICITADA' => 'Solicitada',
        'EN_CAMINO' => 'En camino',
        'RECIBIDA' => 'Recibida',
        'CONFIRMADA' => 'Confirmada',
        'ANULADA' => 'Anulada',
        'ANULADO' => 'Anulado',
        'PAGADA' => 'Pagada',
        'PARCIAL' => 'Parcial',
        'VENCIDA' => 'Vencida',
        'REGISTRADO' => 'Registrado',
        'ABIERTO' => 'Abierto',
        'CERRADO' => 'Cerrado',
        'ABIERTA' => 'Abierta',
        'CERRADA' => 'Cerrada',
        'ENTRADA_COMPRA' => 'Entrada por compra',
        'SALIDA_VENTA' => 'Salida por venta',
        'AJUSTE_POSITIVO' => 'Ajuste positivo',
        'AJUSTE_NEGATIVO' => 'Ajuste negativo',
        'DEVOLUCION_VENTA' => 'Devolución de venta',
        'INGRESO' => 'Ingreso',
        'EGRESO' => 'Egreso',
        'CONTADO' => 'Contado',
        'CREDITO' => 'Crédito',
        'POR_CONFIRMAR' => 'Por confirmar',
        'QR' => 'QR',
        'EFECTIVO' => 'Efectivo',
        'TRANSFERENCIA' => 'Transferencia',
        'SEMANAL' => 'Semanal',
        'QUINCENAL' => 'Quincenal',
        'MENSUAL' => 'Mensual',
        'PAGO_PROVEEDOR' => 'Pago a proveedor',
        'COMPRA' => 'Compra',
        'VENTA' => 'Venta',
        'PAGO' => 'Pago de cliente',
        'MANUAL' => 'Manual',
    ];

    /**
     * Traduce un código de estado o tipo (ej. PENDIENTE_ABASTECIMIENTO) a una etiqueta legible.
     */
    public static function format(?string $codigo): string
    {
        if ($codigo === null || $codigo === '') {
            return '—';
        }

        $clave = strtoupper(trim($codigo));

        if (isset(self::MAPA[$clave])) {
            return self::MAPA[$clave];
        }

        $limpio = mb_strtolower(str_replace('_', ' ', $clave), 'UTF-8');

        return mb_strtoupper(mb_substr($limpio, 0, 1, 'UTF-8'), 'UTF-8').mb_substr($limpio, 1, null, 'UTF-8');
    }
}
