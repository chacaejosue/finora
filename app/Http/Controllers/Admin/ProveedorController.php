<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Listado de proveedores en el panel.
     */
    public function index()
    {
        $proveedores = Proveedor::withCount(['productos', 'compras'])->orderBy('nombre')->paginate(10);

        return view('panel.proveedores.index', [
            'proveedores' => $proveedores,
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo proveedor.
     */
    public function create()
    {
        return view('panel.proveedores.create');
    }

    /**
     * Almacena un nuevo proveedor.
     */
    public function store(ProveedorRequest $request)
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        Proveedor::create($datos);

        return redirect()->route('panel.proveedores.index')
            ->with('exito', 'Proveedor registrado correctamente.');
    }

    /**
     * Muestra el formulario para editar un proveedor.
     */
    public function edit(Proveedor $proveedor)
    {
        $this->recordarRetorno('proveedores', 'panel.proveedores.index');

        return view('panel.proveedores.edit', [
            'proveedor' => $proveedor,
        ]);
    }

    /**
     * Actualiza la información del proveedor.
     */
    public function update(ProveedorRequest $request, Proveedor $proveedor)
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo');

        $proveedor->update($datos);

        return $this->redirigirRetorno('proveedores', 'panel.proveedores.index')
            ->with('exito', 'Proveedor actualizado correctamente.');
    }

    /**
     * Elimina el proveedor si no tiene productos ni compras asociados, o lo desactiva si ya tiene historial.
     */
    public function destroy(Proveedor $proveedor)
    {
        if ($proveedor->productos()->exists() || $proveedor->compras()->exists()) {
            $proveedor->update(['activo' => false]);

            return redirect()->route('panel.proveedores.index')
                ->with('exito', 'Proveedor desactivado porque tiene registros asociados.');
        }

        $proveedor->delete();

        return redirect()->route('panel.proveedores.index')
            ->with('exito', 'Proveedor eliminado correctamente.');
    }
}
