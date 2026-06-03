<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\CategoriaRepositoryInterface;
use App\Http\Resources\CategoriaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriaController extends Controller
{
    protected $categoriaRepository;

    public function __construct(CategoriaRepositoryInterface $categoriaRepository)
    {
        $this->categoriaRepository = $categoriaRepository;
    }

    public function index()
    {
        $categorias = $this->categoriaRepository->getAll();
        
        return response()->json([
            'success' => true,
            'data' => CategoriaResource::collection($categorias),
            'message' => 'Categorías obtenidas correctamente'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'icono' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $categoria = $this->categoriaRepository->create($request->all());
        
        return response()->json([
            'success' => true,
            'data' => new CategoriaResource($categoria),
            'message' => 'Categoría creada correctamente'
        ], 201);
    }

    public function show($id)
    {
        $categoria = $this->categoriaRepository->getWithProducts($id);
        
        if (!$categoria) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => new CategoriaResource($categoria->load('productos')),
            'message' => 'Categoría obtenida correctamente'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255|unique:categorias,nombre,' . $id,
            'descripcion' => 'nullable|string',
            'icono' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $categoria = $this->categoriaRepository->update($id, $request->all());

        if (!$categoria) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new CategoriaResource($categoria),
            'message' => 'Categoría actualizada correctamente'
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->categoriaRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada correctamente'
        ]);
    }
}
