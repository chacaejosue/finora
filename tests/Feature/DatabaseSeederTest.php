<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\CuentaContable;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_principal_carga_datos_de_exposicion_y_plan_contable(): void
    {
        $this->seed();

        $this->assertDatabaseHas('usuarios', ['email' => 'consultora@finora.com', 'rol' => 'CONSULTOR']);
        $this->assertDatabaseHas('usuarios', ['email' => 'colaborador@finora.com', 'rol' => 'COLABORADOR']);
        $this->assertDatabaseHas('usuarios', ['email' => 'ana.lopez@gmail.com', 'rol' => 'CLIENTE']);
        $this->assertGreaterThanOrEqual(5, Categoria::count());
        $this->assertGreaterThanOrEqual(10, Producto::count());
        $this->assertGreaterThan(0, CuentaContable::count());
    }
}
