<?php

namespace App\Repositories\Contracts;

interface MarcaRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getWithProducts($id);
}
