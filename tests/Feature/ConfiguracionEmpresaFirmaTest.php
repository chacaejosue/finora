<?php

namespace Tests\Feature;

use App\Models\ConfiguracionEmpresa;
use App\Models\Usuario;
use Database\Seeders\ContabilidadBoliviaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConfiguracionEmpresaFirmaTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContabilidadBoliviaSeeder::class);

        $this->consultor = Usuario::create([
            'nombre' => 'Consultora',
            'apellido' => 'Empresa',
            'email' => 'consultor.empresa@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'CONSULTOR',
            'activo' => true,
        ]);
    }

    public function test_consultor_puede_personalizar_empresa_y_subir_firmas_png(): void
    {
        Storage::fake('public');

        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($this->consultor)
            ->post(route('contabilidad.configuracion-empresa.update'), [
                'tipo_empresa' => 'SRL',
                'razon_social' => 'Comercial Finora S.R.L.',
                'nit' => '4589123015',
                'ciudad' => 'Santa Cruz - Bolivia',
                'whatsapp_telefono' => '+59172181102',
                'propietario_nombre' => 'Lic. Elena Rojas',
                'propietario_cargo' => 'Gerente General',
                'contador_nombre' => 'Lic. Marco Pérez',
                'contador_cargo' => 'Contador General CAUB 9912',
                'propietario_firma' => UploadedFile::fake()->createWithContent('firma-prop.png', $png1x1),
                'contador_firma' => UploadedFile::fake()->createWithContent('firma-cont.png', $png1x1),
            ])
            ->assertRedirect(route('contabilidad.configuracion-empresa'));

        $activa = ConfiguracionEmpresa::obtenerActiva();
        $this->assertEquals('SRL', $activa['tipo']);
        $this->assertEquals('Capital Social', $activa['nombre_cuenta_capital']);
        $this->assertEquals('Comercial Finora S.R.L.', $activa['razon_social']);
        $this->assertEquals('+59172181102', $activa['whatsapp_telefono']);
        $this->assertEquals('+59172181102', ConfiguracionEmpresa::telefonoWhatsApp());
        $this->assertTrue($activa['propietario_firma_personalizada']);
        $this->assertTrue($activa['contador_firma_personalizada']);

        $registro = ConfiguracionEmpresa::firstOrFail();
        Storage::disk('public')->assertExists($registro->propietario_firma_path);
        Storage::disk('public')->assertExists($registro->contador_firma_path);
    }
}
