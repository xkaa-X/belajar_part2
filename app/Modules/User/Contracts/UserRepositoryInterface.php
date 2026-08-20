<?php

namespace App\Modules\User\Contracts;

use App\Modules\Common\Contracts\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
}