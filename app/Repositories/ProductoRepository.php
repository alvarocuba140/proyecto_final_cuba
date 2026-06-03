<?php

namespace App\Repositories;

use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ProductoRepository implements ProductoRepositoryInterface
{
    protected $model;

    public function __construct(Producto $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with(['categoria', 'marca'])->paginate(15);
    }

    public function findById($id)
    {
        return $this->model->with(['categoria', 'marca', 'etiquetas', 'proveedores', 'valoraciones.user'])->find($id);
    }

    public function getWithRelations($id)
    {
        return $this->model->with(['categoria', 'marca', 'etiquetas', 'proveedores'])->find($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $producto = $this->model->create($data);
            
            if (isset($data['etiquetas'])) {
                $producto->etiquetas()->attach($data['etiquetas']);
            }
            
            if (isset($data['proveedores'])) {
                foreach ($data['proveedores'] as $proveedor) {
                    $producto->proveedores()->attach($proveedor['id'], [
                        'precio_costo' => $proveedor['precio_costo'] ?? 0
                    ]);
                }
            }
            
            return $producto;
        });
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $producto = $this->findById($id);
            
            if (!$producto) {
                return null;
            }
            
            $producto->update($data);
            
            if (isset($data['etiquetas'])) {
                $producto->etiquetas()->sync($data['etiquetas']);
            }
            
            return $producto;
        });
    }

    public function delete($id)
    {
        $producto = $this->findById($id);
        
        if (!$producto) {
            return false;
        }
        
        return $producto->delete();
    }

    public function getByCategoria($categoriaId)
    {
        return $this->model->where('categoria_id', $categoriaId)
            ->with(['categoria', 'marca'])
            ->paginate(15);
    }

    public function getByMarca($marcaId)
    {
        return $this->model->where('marca_id', $marcaId)
            ->with(['categoria', 'marca'])
            ->paginate(15);
    }

    public function getLowStock($limite = 10)
    {
        return $this->model->where('stock', '<', $limite)
            ->with(['categoria', 'marca'])
            ->get();
    }
}
