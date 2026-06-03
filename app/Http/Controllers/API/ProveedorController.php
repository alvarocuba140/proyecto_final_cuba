<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ProveedorRepositoryInterface;
use App\Http\Resources\ProveedorResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProveedorController extends Controller
{
    protected $proveedorRepository;

    public function __construct(ProveedorRepositoryInterface $proveedorRepository)
    {
        $this->proveedorRepository = $proveedorRepository;
    }

    public function index()
    {
        $proveedores = $this->proveedorRepository->getAll();
        
        return response()->json([
            'success' => true,
            'data' => ProveedorResource::collection($proveedores),
            'message' => 'Proveedores obtenidos correctamente'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:proveedores,email',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string',
            'rfc' => 'required|string|unique:proveedores,rfc|max:13'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $proveedor = $this->proveedorRepository->create($request->all());

        return response()->json([
            'success' => true,
            'data' => new ProveedorResource($proveedor),
            'message' => 'Proveedor creado correctamente'
        ], 201);
    }

    public function show($id)
    {
        $proveedor = $this->proveedorRepository->getWithProducts($id);

        if (!$proveedor) {
            return response()->json([
                'success' => false,
                'message' => 'Proveedor no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProveedorResource($proveedor->load('productos')),
            'message' => 'Proveedor obtenido correctamente'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:proveedores,email,' . $id,
            'telefono' => 'sometimes|string|max:20',
            'direccion' => 'sometimes|string',
            'rfc' => 'sometimes|string|unique:proveedores,rfc,' . $id . '|max:13'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $proveedor = $this->proveedorRepository->update($id, $request->all());

        if (!$proveedor) {
            return response()->json([
                'success' => false,
                'message' => 'Proveedor no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProveedorResource($proveedor),
            'message' => 'Proveedor actualizado correctamente'
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->proveedorRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Proveedor no encontrado o tiene productos asociados'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Proveedor eliminado correctamente'
        ]);
    }
}
