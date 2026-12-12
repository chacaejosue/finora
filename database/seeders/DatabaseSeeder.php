<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeder principal del proyecto: carga únicamente el plan de cuentas base.
     * El primer consultor se crea por consola con: php artisan finora:crear-consultor
     */
    public function run(): void
    {
        $this->call([
            ContabilidadBoliviaSeeder::class,
        ]);
    }
}
