<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ConfiguracionEmpresa extends Model
{
    protected $table = 'configuracion_empresa';

    protected $fillable = [
        'tipo_empresa',
        'razon_social',
        'nit',
        'ciudad',
        'propietario_nombre',
        'propietario_cargo',
        'propietario_firma_path',
        'contador_nombre',
        'contador_cargo',
        'contador_firma_path',
    ];

    /**
     * Devuelve la configuración activa de empresa (BD con respaldo en config/finora.php).
     */
    public static function obtenerActiva(): array
    {
        $registro = static::query()->first();

        $tipo = strtoupper((string) ($registro?->tipo_empresa ?: config('finora.empresa_tipo', 'UNIPERSONAL')));
        $esUnipersonal = $tipo !== 'SRL' && $tipo !== 'SA';

        $propFirmaPath = $registro?->propietario_firma_path;
        $contFirmaPath = $registro?->contador_firma_path;

        return [
            'tipo' => $tipo,
            'es_unipersonal' => $esUnipersonal,
            'razon_social' => $registro?->razon_social ?: (string) config('finora.empresa_nombre', 'Natura Cosméticos Bolivia'),
            'nit' => $registro?->nit ?: (string) config('finora.empresa_nit', '1234567890'),
            'ciudad' => $registro?->ciudad ?: (string) config('finora.empresa_ciudad', 'Camiri - Bolivia'),
            'propietario_nombre' => $registro?->propietario_nombre ?: (string) config('finora.empresa_propietario', 'Lic. María'),
            'propietario_cargo' => $registro?->propietario_cargo ?: (string) config('finora.empresa_cargo', 'Propietaria • Consultora Natura'),
            'propietario_firma_url' => $propFirmaPath ? Storage::url($propFirmaPath) : asset('images/firmas/firma-maria.svg'),
            'propietario_firma_personalizada' => (bool) $propFirmaPath,
            'contador_nombre' => $registro?->contador_nombre ?: 'Lic. Carlos Morales',
            'contador_cargo' => $registro?->contador_cargo ?: 'Asesor Contable Externo (Mat. CAUB 4821)',
            'contador_firma_url' => $contFirmaPath ? Storage::url($contFirmaPath) : asset('images/firmas/firma-contador.svg'),
            'contador_firma_personalizada' => (bool) $contFirmaPath,
            'nombre_cuenta_capital' => $esUnipersonal ? 'Capital Unipersonal' : 'Capital Social',
        ];
    }
}
