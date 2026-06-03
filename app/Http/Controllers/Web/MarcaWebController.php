<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MarcaWebController extends Controller
{
    public function index()
    {
        $marcas = Marca::withCount('productos')->latest()->paginate(12);

        return view('marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('marcas.form', ['marca' => new Marca()]);
    }

    public function store(Request $request)
    {
        Marca::create($this->validatedData($request));

        return redirect()->route('marcas.index')
            ->with('success', 'Marca creada exitosamente');
    }

    public function show($id)
    {
        $marca = Marca::with('productos.categoria')->findOrFail($id);

        return view('marcas.show', compact('marca'));
    }

    public function edit($id)
    {
        return view('marcas.form', ['marca' => Marca::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $marca = Marca::findOrFail($id);
        $marca->update($this->validatedData($request, $id));

        return redirect()->route('marcas.index')
            ->with('success', 'Marca actualizada exitosamente');
    }

    public function destroy($id)
    {
        $marca = Marca::findOrFail($id);

        if ($marca->productos()->exists()) {
            return redirect()->route('marcas.index')
                ->with('error', 'No se puede eliminar la marca porque tiene productos asociados');
        }

        $marca->delete();

        return redirect()->route('marcas.index')
            ->with('success', 'Marca eliminada exitosamente');
    }

    private function validatedData(Request $request, ?int $marcaId = null): array
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:marcas,nombre,' . $marcaId,
            'pais' => 'nullable|string|max:255',
        ]);

        $data['slug'] = Str::slug($data['nombre']);

        return $data;
    }
}
