<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeder principal del proyecto: carga datos de exposición y el plan contable.
     */
    public function run(): void
    {
        $this->call([
            SuperExposicionSeeder::class,
        ]);
    }
}
