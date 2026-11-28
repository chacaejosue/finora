<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodoContable extends Model
{
    protected $table = 'periodos_contables';

    protected $fillable = [
        'anio',
        'mes',
        'estado',
        'cerrado_por_usuario_id',
        'fecha_cierre',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'mes' => 'integer',
            'fecha_cierre' => 'datetime',
        ];
    }

    public function cerradoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cerrado_por_usuario_id');
    }

    public static function estaCerrado(int $anio, int $mes): bool
    {
        return static::where('anio', $anio)
            ->where('mes', $mes)
            ->where('estado', 'CERRADO')
            ->exists();
    }
}
