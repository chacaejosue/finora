<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfiguracionContable extends Model
{
    protected $table = 'configuracion_contable';

    protected $fillable = [
        'clave',
        'nombre',
        'descripcion',
        'codigo_defecto',
        'cuenta_contable_id',
    ];

    public function cuentaContable(): BelongsTo
    {
        return $this->belongsTo(CuentaContable::class, 'cuenta_contable_id');
    }
}
