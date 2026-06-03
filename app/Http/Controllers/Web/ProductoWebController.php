<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductoWebController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'marca'])
            ->latest()
            ->paginate(12);

        $totalProductos = Producto::count();
        $totalStock = Producto::sum('stock');
        $valorInventario = Producto::selectRaw('COALESCE(SUM(precio * stock), 0) as valor')->value('valor');
        $stockBajo = Producto::where('stock', '<', 10)->count();

        return view('productos.index', compact(
            'productos',
            'totalProductos',
            'totalStock',
            'valorInventario',
            'stockBajo'
        ));
    }

    public function create()
    {
        return view('productos.form', [
            'producto' => new Producto(['estado' => 'activo']),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'marcas' => Marca::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['user_id'] = Auth::id();

        Producto::create($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente');
    }

    public function show($id)
    {
        $producto = Producto::with(['categoria', 'marca', 'user', 'proveedores', 'etiquetas'])
            ->findOrFail($id);

        return view('productos.show', compact('producto'));
    }

    public function edit($id)
    {
        return view('productos.form', [
            'producto' => Producto::findOrFail($id),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'marcas' => Marca::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($this->validatedData($request, $producto->id));

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy($id)
    {
        Producto::findOrFail($id)->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado exitosamente');
    }

    private function validatedData(Request $request, ?int $productoId = null): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:productos,sku,' . $productoId,
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo,discontinuado',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
        ]);
    }
}
