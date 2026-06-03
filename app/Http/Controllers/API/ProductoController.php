<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Http\Resources\ProductoResource;
use App\Http\Resources\ProductoCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    protected $productoRepository;

    public function __construct(ProductoRepositoryInterface $productoRepository)
    {
        $this->productoRepository = $productoRepository;
    }

    public function index()
    {
        $productos = $this->productoRepository->getAll();
        
        return response()->json([
            'success' => true,
            'data' => new ProductoCollection($productos),
            'message' => 'Productos obtenidos correctamente'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|unique:productos,sku',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo,discontinuado',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['user_id'] = 1;

        $producto = $this->productoRepository->create($data);

        return response()->json([
            'success' => true,
            'data' => new ProductoResource($producto->load(['categoria', 'marca', 'etiquetas', 'proveedores'])),
            'message' => 'Producto creado correctamente'
        ], 201);
    }

    public function show($id)
    {
        $producto = $this->productoRepository->findById($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProductoResource($producto),
            'message' => 'Producto obtenido correctamente'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255',
            'sku' => 'sometimes|string|unique:productos,sku,' . $id,
            'descripcion' => 'sometimes|string',
            'precio' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'estado' => 'sometimes|in:activo,inactivo,discontinuado',
            'categoria_id' => 'sometimes|exists:categorias,id',
            'marca_id' => 'sometimes|exists:marcas,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $producto = $this->productoRepository->update($id, $request->all());

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProductoResource($producto->load(['categoria', 'marca', 'etiquetas', 'proveedores'])),
            'message' => 'Producto actualizado correctamente'
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->productoRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado correctamente'
        ]);
    }

    public function porCategoria($categoriaId)
    {
        $productos = $this->productoRepository->getByCategoria($categoriaId);

        return response()->json([
            'success' => true,
            'data' => new ProductoCollection($productos),
            'message' => 'Productos por categoría'
        ]);
    }

    public function porMarca($marcaId)
    {
        $productos = $this->productoRepository->getByMarca($marcaId);

        return response()->json([
            'success' => true,
            'data' => new ProductoCollection($productos),
            'message' => 'Productos por marca'
        ]);
    }

    public function stockBajo()
    {
        $productos = $this->productoRepository->getLowStock(10);

        return response()->json([
            'success' => true,
            'data' => ProductoResource::collection($productos),
            'message' => 'Productos con stock bajo'
        ]);
    }
}
