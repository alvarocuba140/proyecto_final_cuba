<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\MarcaRepositoryInterface;
use App\Http\Resources\MarcaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MarcaController extends Controller
{
    protected $marcaRepository;

    public function __construct(MarcaRepositoryInterface $marcaRepository)
    {
        $this->marcaRepository = $marcaRepository;
    }

    public function index()
    {
        $marcas = $this->marcaRepository->getAll();
        
        return response()->json([
            'success' => true,
            'data' => MarcaResource::collection($marcas),
            'message' => 'Marcas obtenidas correctamente'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:marcas,nombre',
            'pais' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $marca = $this->marcaRepository->create($request->all());
        
        return response()->json([
            'success' => true,
            'data' => new MarcaResource($marca),
            'message' => 'Marca creada correctamente'
        ], 201);
    }

    public function show($id)
    {
        $marca = $this->marcaRepository->getWithProducts($id);
        
        if (!$marca) {
            return response()->json([
                'success' => false,
                'message' => 'Marca no encontrada'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => new MarcaResource($marca->load('productos')),
            'message' => 'Marca obtenida correctamente'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255|unique:marcas,nombre,' . $id,
            'pais' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $marca = $this->marcaRepository->update($id, $request->all());

        if (!$marca) {
            return response()->json([
                'success' => false,
                'message' => 'Marca no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new MarcaResource($marca),
            'message' => 'Marca actualizada correctamente'
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->marcaRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Marca no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Marca eliminada correctamente'
        ]);
    }
}
