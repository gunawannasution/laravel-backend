<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    // Menggunakan Constructor Injection untuk Service
    public function __construct(protected ProductService $service) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->service->getAll()
        ]);
    }

    public function show($id): JsonResponse
    {
        $produk = $this->service->getById($id);

        if (!$produk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['data' => $produk]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $produk = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $produk
        ], 201);
    }

    public function update(StoreProductRequest $request, $id): JsonResponse
    {
        $produk = $this->service->update($id, $request->validated());

        if (!$produk) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Data berhasil diubah',
            'data' => $produk
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Data tidak ditemukan atau gagal dihapus'], 404);
        }

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
