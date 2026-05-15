<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Comisión por defecto (%)
    |--------------------------------------------------------------------------
    | Porcentaje que la plataforma retiene de cada venta del vendedor.
    */
    'default_commission' => env('MARKETPLACE_COMMISSION', 10),

    /*
    |--------------------------------------------------------------------------
    | Auto-aprobación de vendedores
    |--------------------------------------------------------------------------
    | Si es true, los vendedores se aprueban automáticamente al registrarse.
    */
    'auto_approve_sellers' => env('MARKETPLACE_AUTO_APPROVE', false),

    /*
    |--------------------------------------------------------------------------
    | Métodos de pago a vendedores
    |--------------------------------------------------------------------------
    */
    'payout_methods' => ['bank_transfer', 'paypal', 'manual'],

    /*
    |--------------------------------------------------------------------------
    | Umbral mínimo de retiro (en la moneda de la tienda)
    |--------------------------------------------------------------------------
    */
    'minimum_payout' => env('MARKETPLACE_MIN_PAYOUT', 50),

    /*
    |--------------------------------------------------------------------------
    | Estados de comisión
    |--------------------------------------------------------------------------
    */
    'commission_statuses' => [
        'pending'   => 'Pendiente',
        'approved'  => 'Aprobada',
        'paid'      => 'Pagada',
        'cancelled' => 'Cancelada',
    ],
];
