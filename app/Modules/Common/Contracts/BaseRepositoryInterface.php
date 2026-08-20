<?php

namespace App\Modules\Common\Contracts;

interface BaseRepositoryInterface
{
    public function findById(int $id);
    public function create(array $data);
}