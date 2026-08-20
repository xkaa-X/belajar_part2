<?php

namespace App\Modules\Product\Contracts;

use App\Modules\Common\Contracts\BaseRepositoryInterface;

interface ProductRepositoryInterface extends BaseRepositoryInterface
{
    public function getAll();
    public function update(int $id, array $data);
    public function delete(int $id);
}