<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Listado de categorías en el panel.
     */
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('nombre')->paginate(10);

        return view('panel.categorias.index', [
            'categorias' => $categorias,
        ]);
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     */
    public function create()
    {
        return view('panel.categorias.create');
    }

    /**
     * Almacena una nueva categoría.
     */
    public function store(CategoriaRequest $request)
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        Categoria::create($datos);

        return redirect()->route('panel.categorias.index')
            ->with('exito', 'Categoría registrada correctamente.');
    }

    /**
     * Muestra el formulario para editar una categoría.
     */
    public function edit(Categoria $categoria)
    {
        $this->recordarRetorno('categorias', 'panel.categorias.index');

        return view('panel.categorias.edit', [
            'categoria' => $categoria,
        ]);
    }

    /**
     * Actualiza la información de la categoría.
     */
    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $categoria->update($datos);

        return $this->redirigirRetorno('categorias', 'panel.categorias.index')
            ->with('exito', 'Categoría actualizada correctamente.');
    }

    /**
     * Elimina la categoría si no tiene productos asociados, o la desactiva si ya tiene.
     */
    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            $categoria->update(['activo' => false]);

            return redirect()->route('panel.categorias.index')
                ->with('exito', 'Categoría desactivada porque tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('panel.categorias.index')
            ->with('exito', 'Categoría eliminada correctamente.');
    }
}
