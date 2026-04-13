<?php

namespace App\Repositories\Contracts;

interface ProductRepositoryInterface {
    public function getALL();
    public function find(int $id);
    public function save(array $data);
    public function update(array $data, int $id);
    public function delete(int $id);

}
