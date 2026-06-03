<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorWebController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::withCount('productos')->latest()->paginate(12);

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.form', ['proveedor' => new Proveedor()]);
    }

    public function store(Request $request)
    {
        Proveedor::create($this->validatedData($request));

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor creado exitosamente');
    }

    public function show($id)
    {
        $proveedor = Proveedor::with('productos.marca', 'productos.categoria')->findOrFail($id);

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit($id)
    {
        return view('proveedores.form', ['proveedor' => Proveedor::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update($this->validatedData($request, $id));

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente');
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);

        if ($proveedor->productos()->exists()) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar el proveedor porque tiene productos asociados');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado exitosamente');
    }

    private function validatedData(Request $request, ?int $proveedorId = null): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:proveedores,email,' . $proveedorId,
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'rfc' => 'required|string|max:13|unique:proveedores,rfc,' . $proveedorId,
        ]);
    }
}
