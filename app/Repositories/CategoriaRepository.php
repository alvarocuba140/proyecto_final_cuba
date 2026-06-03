<?php

namespace App\Repositories;

use App\Repositories\Contracts\CategoriaRepositoryInterface;
use App\Models\Categoria;
use Illuminate\Support\Str;

class CategoriaRepository implements CategoriaRepositoryInterface
{
    protected $model;

    public function __construct(Categoria $model)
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
        $categoria = $this->findById($id);
        
        if (!$categoria) {
            return null;
        }
        
        if (isset($data['nombre'])) {
            $data['slug'] = Str::slug($data['nombre']);
        }
        
        $categoria->update($data);
        return $categoria;
    }

    public function delete($id)
    {
        $categoria = $this->findById($id);
        
        if (!$categoria) {
            return false;
        }
        
        return $categoria->delete();
    }
}
