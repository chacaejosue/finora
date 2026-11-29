<?php

namespace App\Support;

final class FormateadorMoneda
{
    public static function format(float|int|string|null $amount): string
    {
        return 'Bs '.number_format((float) ($amount ?? 0), 2, ',', '.');
    }
}
