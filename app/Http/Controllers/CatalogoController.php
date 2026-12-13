<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function landing(): View
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        $baseQuery = Producto::with(['categoria', 'proveedor'])
            ->where('activo', true)
            ->where('publicado', true)
            ->whereHas('categoria', fn ($query) => $query->where('activo', true));

        // 1. Productos con likes prioritarios (máximo 4) sin cargar toda la tabla
        $likedProducts = (clone $baseQuery)
            ->where('likes', '>', 0)
            ->orderByDesc('likes')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        // 2. Completar hasta 4 destacados con productos aleatorios si faltan
        $needed = 4 - $likedProducts->count();
        $randomFill = collect();
        if ($needed > 0) {
            $likedIds = $likedProducts->pluck('id');
            $randomFill = (clone $baseQuery)
                ->when($likedIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $likedIds))
                ->inRandomOrder()
                ->take($needed)
                ->get();
        }

        $destacados = $likedProducts->concat($randomFill)->values();
        $productos = $destacados;

        $maxDescuentoOferta = (int) (clone $baseQuery)
            ->where('en_oferta', true)
            ->whereNotNull('precio_oferta')
            ->where('precio_oferta', '>', 0)
            ->whereColumn('precio_oferta', '<', 'precio_venta_actual')
            ->get(['precio_venta_actual', 'precio_oferta'])
            ->map(fn (Producto $p) => (int) round((($p->precio_venta_actual - $p->precio_oferta) / $p->precio_venta_actual) * 100))
            ->max();

        return view('landing', compact('categorias', 'productos', 'destacados', 'maxDescuentoOferta'));
    }

    /**
     * Muestra el catálogo público de productos clasificados por categoría y ofertas.
     */
    public function index(Request $request)
    {
        $categorias = Categoria::where('activo', true)
            ->withCount(['productos' => function ($q) {
                $q->where('activo', true)->where('publicado', true);
            }])
            ->orderBy('nombre', 'asc')
            ->get();

        $categoriaSlug = $request->string('categoria')->toString();
        $soloOfertas = $request->boolean('ofertas') || $categoriaSlug === 'ofertas' || $request->string('filtro')->toString() === 'ofertas';
        $soloStock = $request->boolean('en_stock') || $categoriaSlug === 'en-stock' || $request->string('filtro')->toString() === 'stock';

        $categoriaSeleccionada = ($soloOfertas || $soloStock) ? null : $categorias->first(
            fn (Categoria $categoria): bool => Str::slug($categoria->nombre) === $categoriaSlug
        );

        $isServerFiltered = (bool) ($soloOfertas || $soloStock || $categoriaSeleccionada || $request->filled('buscar'));

        $baseQuery = Producto::with(['categoria', 'proveedor'])
            ->where('activo', true)
            ->where('publicado', true)
            ->whereHas('categoria', fn ($query) => $query->where('activo', true));

        $productos = (clone $baseQuery)
            ->when($soloOfertas, fn ($query) => $query->enOferta())
            ->when($soloStock, fn ($query) => $query->conStockDisponible())
            ->when(! $soloOfertas && ! $soloStock && $categoriaSeleccionada, fn ($query) => $query->where('categoria_id', $categoriaSeleccionada->id))
            ->orderBy('nombre', 'asc')
            ->get();

        // Si no hay filtro de servidor, reutilizar $productos sin repetir consulta
        $productosBusqueda = ($soloOfertas || $soloStock || $categoriaSeleccionada)
            ? Producto::with('categoria')
                ->where('activo', true)
                ->where('publicado', true)
                ->whereHas('categoria', fn ($query) => $query->where('activo', true))
                ->orderBy('nombre')
                ->get(['id', 'categoria_id', 'nombre', 'precio_venta_actual', 'precio_oferta', 'en_oferta'])
            : $productos;

        $totalProductos = $productosBusqueda->count();
        $totalOfertas = $productosBusqueda->filter(
            fn ($p) => (bool) ($p->en_oferta || ($p->precio_oferta !== null && $p->precio_oferta < $p->precio_venta_actual))
        )->count();

        $totalEnStock = (clone $baseQuery)
            ->conStockDisponible()
            ->count();

        return view('categorias', [
            'categorias' => $categorias,
            'productos' => $productos,
            'productosBusqueda' => $productosBusqueda,
            'categoriaSeleccionada' => $categoriaSeleccionada,
            'soloOfertas' => $soloOfertas,
            'totalOfertas' => $totalOfertas,
            'soloStock' => $soloStock,
            'totalEnStock' => $totalEnStock,
            'totalProductos' => $totalProductos,
            'isServerFiltered' => $isServerFiltered,
        ]);
    }

    /**
     * Acceso directo al catálogo filtrado por productos en oferta.
     */
    public function ofertas(Request $request)
    {
        $request->merge(['ofertas' => 1]);

        return $this->index($request);
    }

    /**
     * Alterna o registra el me gusta (corazón) de un producto.
     */
    public function toggleLike(Request $request, Producto $producto)
    {
        $action = $request->input('action'); // 'like' | 'unlike' | null

        if ($action === 'unlike') {
            $producto->likes = max(0, ((int) $producto->likes) - 1);
            $liked = false;
        } elseif ($action === 'like') {
            $producto->likes = ((int) $producto->likes) + 1;
            $liked = true;
        } else {
            $likedIds = session()->get('finora_liked_products', []);
            if (in_array($producto->id, $likedIds)) {
                $producto->likes = max(0, ((int) $producto->likes) - 1);
                $likedIds = array_diff($likedIds, [$producto->id]);
                $liked = false;
            } else {
                $producto->likes = ((int) $producto->likes) + 1;
                $likedIds[] = $producto->id;
                $liked = true;
            }
            session()->put('finora_liked_products', array_values($likedIds));
        }

        $producto->save();

        return response()->json([
            'success' => true,
            'likes' => (int) $producto->likes,
            'liked' => $liked,
        ]);
    }
}
