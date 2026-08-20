<?php

namespace App\Modules\Product\Services;

use App\Modules\Product\Contracts\ProductRepositoryInterface;
use Exception;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository) {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts() {
        return $this->productRepository->getAll();
    }

    public function getProductById(int $id) {
        $product = $this->productRepository->findById($id);
        if(!$product) {
            throw new Exception('Produk Tidak Di Temukan');
        }
        return $product;
    }

    public function createProduct(array $data) {
        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data) {
        $product = $this->productRepository->update($id, $data);
        if(!$product) {
            throw new Exception('Gagal Mengupdate Data');
        }
        return $product;
    }

    public function deleteProduct(int $id) {
        $deleted = $this->productRepository->delete($id);
        
        if(!$deleted) {
            throw new Exception('Gagal Menghapus Produk.');
        }
    }
}