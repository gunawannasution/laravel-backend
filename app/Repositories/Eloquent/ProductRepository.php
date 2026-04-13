<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    // Hapus throw Exception agar class bisa digunakan
    public function __construct(private Product $model) {}

    public function getALL()
    {
        // latest() adalah method, bukan properti. Harus pakai tanda kurung ().
        return $this->model->latest()->get();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function save(array $data)
    {
        return $this->model->create($data);
    }

    public function update(array $data, int $id)
    {
        $produk = $this->model->find($id);

        if ($produk) {
            $produk->update($data);
            return $produk;
        }

        return null;
    }

    public function delete(int $id)
    {
        $produk = $this->model->find($id);

        if ($produk) {
            return $produk->delete();
        }

        return false;
    }
}
