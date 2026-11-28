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
    'empresa_nombre'      => env('FINORA_EMPRESA_NOMBRE', 'Natura Cosméticos Bolivia'),
    'empresa_nit'         => env('FINORA_EMPRESA_NIT', '1234567890'),
    'empresa_ciudad'      => env('FINORA_EMPRESA_CIUDAD', 'Camiri - Bolivia'),
    'empresa_propietario' => env('FINORA_EMPRESA_PROPIETARIO', 'Lic. María'),
    'empresa_cargo'       => env('FINORA_EMPRESA_CARGO', 'Propietaria • Consultora Natura'),

    'currency_code' => 'BOB',
    'currency_symbol' => 'Bs',
    'exchange_rate_url' => env('FINORA_EXCHANGE_RATE_URL', 'https://www.bcb.gob.bo/librerias/indicadores/otras/ultimo.php'),
    'exchange_rate_verify_ssl' => env('FINORA_EXCHANGE_RATE_VERIFY_SSL', false),
    'exchange_rate_cache_minutes' => env('FINORA_EXCHANGE_RATE_CACHE_MINUTES', 1440),
    'usd_to_bob_fallback' => env('FINORA_USD_TO_BOB_FALLBACK', 12.00),
    'demo_consultor_email' => env('FINORA_DEMO_CONSULTOR_EMAIL', 'consultora.demo@finora.test'),
    'demo_colaborador_email' => env('FINORA_DEMO_COLABORADOR_EMAIL', 'colaborador.demo@finora.test'),
    'demo_cliente_email' => env('FINORA_DEMO_CLIENTE_EMAIL', 'ana.cliente@finora.test'),
    'demo_consultor_password' => env('FINORA_DEMO_CONSULTOR_PASSWORD', 'FinoraDemo2026!'),
    'demo_colaborador_password' => env('FINORA_DEMO_COLABORADOR_PASSWORD', 'FinoraDemo2026!'),
    'demo_cliente_password' => env('FINORA_DEMO_CLIENTE_PASSWORD', 'FinoraDemo2026!'),
];
