<?php

namespace App\Modules\Product\Repositories;

use App\Models\Product;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\Product\Contracts\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model) {
        parent::__construct($model);
    }

    public function getAll() {
        return $this->model->all();
    }

    public function update(int $id, array $data) {
        $product = $this->findById($id);
        if ($product) {
            $product->update($data);
            return $product;
        }
        return null;
    }

    public function delete(int $id) {
        $product = $this->findById($id);
        if ($product) {
            return $product->delete();
        }
        return false; 
    }
}