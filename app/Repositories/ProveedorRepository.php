<?php

namespace App\Repositories;

use App\Repositories\Contracts\ProveedorRepositoryInterface;
use App\Models\Proveedor;

class ProveedorRepository implements ProveedorRepositoryInterface
{
    protected $model;

    public function __construct(Proveedor $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with('productos')->paginate(15);
    }

    public function findById($id)
    {
        return $this->model->with('productos')->find($id);
    }

    public function getWithProducts($id)
    {
        return $this->model->with('productos')->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $proveedor = $this->findById($id);
        
        if (!$proveedor) {
            return null;
        }
        
        $proveedor->update($data);
        return $proveedor;
    }

    public function delete($id)
    {
        $proveedor = $this->findById($id);
        
        if (!$proveedor) {
            return false;
        }
        

        if ($proveedor->productos()->count() > 0) {
            return false;
        }
        
        return $proveedor->delete();
    }
}
