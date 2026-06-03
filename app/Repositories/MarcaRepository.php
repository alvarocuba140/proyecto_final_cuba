<?php

namespace App\Repositories;

use App\Repositories\Contracts\MarcaRepositoryInterface;
use App\Models\Marca;
use Illuminate\Support\Str;

class MarcaRepository implements MarcaRepositoryInterface
{
    protected $model;

    public function __construct(Marca $model)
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
        $data['slug'] = Str::slug($data['nombre']);
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $marca = $this->findById($id);
        
        if (!$marca) {
            return null;
        }
        
        if (isset($data['nombre'])) {
            $data['slug'] = Str::slug($data['nombre']);
        }
        
        $marca->update($data);
        return $marca;
    }

    public function delete($id)
    {
        $marca = $this->findById($id);
        
        if (!$marca) {
            return false;
        }
        
        return $marca->delete();
    }
}
