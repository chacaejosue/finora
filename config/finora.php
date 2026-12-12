<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Datos de la Empresa y Tipo Societario (Bolivia)
    |--------------------------------------------------------------------------
    | Nombre comercial, tipo de empresa ('UNIPERSONAL' o 'SRL'), NIT y firmas.
    | En empresas unipersonales, la cuenta de inicio se denomina "Capital Unipersonal".
    | En sociedades (SRL / SA), se denomina "Capital Social".
    |
    | Formato NIT Bolivia: 7-13 dígitos numéricos.
    |
    */
    'empresa_tipo'        => env('FINORA_EMPRESA_TIPO', 'UNIPERSONAL'),
    'empresa_nombre'      => env('FINORA_EMPRESA_NOMBRE', 'Finora Comercial'),
    'empresa_nit'         => env('FINORA_EMPRESA_NIT', '1234567890'),
    'empresa_ciudad'      => env('FINORA_EMPRESA_CIUDAD', 'Camiri - Bolivia'),
    'empresa_propietario' => env('FINORA_EMPRESA_PROPIETARIO', 'Lic. María'),
    'empresa_cargo'       => env('FINORA_EMPRESA_CARGO', 'Propietaria / Titular'),

    'usd_to_bob_rate' => env('FINORA_USD_TO_BOB_RATE', 12.00),
];
