<?php

namespace App\Modules\Kategori\Contracts;

use App\Modules\Common\Contracts\BaseRepositoryInterface;

interface KategoriRepositoryInterface extends BaseRepositoryInterface
{
    public function getAll();
    public function update(int $id, array $data);
    public function delete(int $id);
}