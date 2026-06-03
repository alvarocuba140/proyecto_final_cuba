<?php

namespace App\Repositories\Contracts;

interface ProductoRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getByCategoria($categoriaId);
    public function getByMarca($marcaId);
    public function getLowStock($limite = 10);
    public function getWithRelations($id);
}
