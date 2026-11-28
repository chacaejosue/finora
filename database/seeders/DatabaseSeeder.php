<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Semilla base: usuarios, plan contable y catálogo, sin operaciones.
     */
    public function run(): void
    {
        // 1. Plan de cuentas contables (necesario para el Balance de Apertura)
        $this->call([
            ContabilidadBoliviaSeeder::class,
        ]);

        // 2. Usuarios base para probar los tres roles del sistema
        $consultorEmail = (string) config('finora.demo_consultor_email', 'consultora.demo@finora.test');
        $consultorPassword = (string) config('finora.demo_consultor_password', 'FinoraDemo2026!');
        $colaboradorEmail = (string) config('finora.demo_colaborador_email', 'colaborador.demo@finora.test');
        $colaboradorPassword = (string) config('finora.demo_colaborador_password', 'FinoraDemo2026!');
        $clienteEmail = (string) config('finora.demo_cliente_email', 'ana.cliente@finora.test');
        $clientePassword = (string) config('finora.demo_cliente_password', 'FinoraDemo2026!');

        if (! Usuario::where('email', $consultorEmail)->exists()) {
            Usuario::create([
                'nombre' => 'Consultora',
                'apellido' => 'Finora',
                'email' => $consultorEmail,
                'telefono' => '70000000',
                'genero' => 'FEMENINO',
                'password' => Hash::make($consultorPassword),
                'rol' => 'CONSULTOR',
                'activo' => true,
            ]);
        }

        Usuario::firstOrCreate(
            ['email' => $colaboradorEmail],
            [
                'nombre' => 'Colaborador',
                'apellido' => 'Finora',
                'telefono' => '70000001',
                'password' => Hash::make($colaboradorPassword),
                'rol' => 'COLABORADOR',
                'activo' => true,
            ]
        );

        Usuario::firstOrCreate(
            ['email' => $clienteEmail],
            [
                'nombre' => 'Ana',
                'apellido' => 'Cliente',
                'telefono' => '71100001',
                'password' => Hash::make($clientePassword),
                'rol' => 'CLIENTE',
                'activo' => true,
                'observaciones' => 'Cliente demo para pruebas del portal.',
            ]
        );

        // 3. Proveedor base obligatorio para los productos del catálogo
        $proveedor = Proveedor::firstOrCreate(
            ['nombre' => 'Natura Cosméticos Bolivia'],
            [
                'telefono' => '800-10-6288',
                'email' => 'atencion@natura.com.bo',
                'sitio_web' => 'https://www.natura.com.bo',
                'activo' => true,
            ]
        );

        // 4. Categorías base
        $categoriasBase = [
            ['nombre' => 'Perfumería', 'descripcion' => 'Fragancias y perfumería fina masculina y femenina.'],
            ['nombre' => 'Cuidado facial', 'descripcion' => 'Tratamientos Chronos, antiseñales y limpieza de cutis.'],
            ['nombre' => 'Cuidado corporal', 'descripcion' => 'Hidratantes Tododia, aceites trifásicos Ekos y jabones.'],
            ['nombre' => 'Maquillaje', 'descripcion' => 'Bases, labiales y productos de belleza UNA y Faces.'],
            ['nombre' => 'Higiene personal', 'descripcion' => 'Desodorantes, shampoo, acondicionadores y cuidado diario.'],
        ];

        $categorias = [];
        foreach ($categoriasBase as $cat) {
            $categorias[$cat['nombre']] = Categoria::firstOrCreate(
                ['nombre' => $cat['nombre']],
                [...$cat, 'activo' => true]
            );
        }

        // 5. Productos de catálogo sin stock ni movimientos iniciales
        $productos = [
            ['codigo' => 'FIN-PER-001', 'nombre' => 'Brisa de Montaña 50 ml', 'categoria' => 'Perfumería', 'precio' => 24.00, 'imagen' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80'],
            ['codigo' => 'FIN-PER-002', 'nombre' => 'Luz de Jardín 50 ml', 'categoria' => 'Perfumería', 'precio' => 29.00, 'imagen' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600&q=80'],
            ['codigo' => 'FIN-PER-003', 'nombre' => 'Cítrico de Amanecer 100 ml', 'categoria' => 'Perfumería', 'precio' => 32.00, 'imagen' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=600&q=80'],
            ['codigo' => 'FIN-FAC-001', 'nombre' => 'Crema Facial Hidratación 50 g', 'categoria' => 'Cuidado facial', 'precio' => 18.50, 'imagen' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=600&q=80'],
            ['codigo' => 'FIN-FAC-002', 'nombre' => 'Gel Limpiador Suave 120 ml', 'categoria' => 'Cuidado facial', 'precio' => 16.00, 'imagen' => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=600&q=80'],
            ['codigo' => 'FIN-COR-001', 'nombre' => 'Loción Corporal Cacao 200 ml', 'categoria' => 'Cuidado corporal', 'precio' => 14.00, 'imagen' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=600&q=80'],
            ['codigo' => 'FIN-COR-002', 'nombre' => 'Aceite Corporal Semillas 100 ml', 'categoria' => 'Cuidado corporal', 'precio' => 19.00, 'imagen' => 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?w=600&q=80'],
            ['codigo' => 'FIN-MAQ-001', 'nombre' => 'Labial Coral Suave', 'categoria' => 'Maquillaje', 'precio' => 12.00, 'imagen' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=600&q=80'],
            ['codigo' => 'FIN-MAQ-002', 'nombre' => 'Máscara de Pestañas Volumen', 'categoria' => 'Maquillaje', 'precio' => 15.50, 'imagen' => 'https://images.unsplash.com/photo-1631214524020-7e18db9a8f92?w=600&q=80'],
            ['codigo' => 'FIN-HIG-001', 'nombre' => 'Desodorante Frescura Diaria', 'categoria' => 'Higiene personal', 'precio' => 9.00, 'imagen' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=600&q=80'],
            ['codigo' => 'FIN-HIG-002', 'nombre' => 'Kit Higiene de Viaje', 'categoria' => 'Higiene personal', 'precio' => 11.50, 'imagen' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=600&q=80'],
        ];

        foreach ($productos as $producto) {
            Producto::firstOrCreate(
                ['codigo' => $producto['codigo']],
                [
                    'proveedor_id' => $proveedor->id,
                    'marca_linea' => 'Finora Demo',
                    'categoria_id' => $categorias[$producto['categoria']]->id,
                    'nombre' => $producto['nombre'],
                    'descripcion' => 'Producto de demostración para el catálogo. Registra el stock real desde el formulario del consultor.',
                    'precio_venta_actual' => $producto['precio'],
                    'costo_promedio' => 0,
                    'imagen_principal' => $producto['imagen'],
                    'publicado' => true,
                    'activo' => true,
                ]
            );
        }
    }
}
