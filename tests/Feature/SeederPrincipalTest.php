<?php

namespace Tests\Feature;

use App\Models\CuentaContable;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederPrincipalTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_principal_carga_solo_el_plan_contable(): void
    {
        $this->seed();

        $this->assertGreaterThan(0, CuentaContable::count());
        $this->assertSame(0, Usuario::count());
        $this->assertSame(0, Producto::count());
    }
}
