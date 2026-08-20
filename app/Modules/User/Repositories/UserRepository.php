<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\User\Contracts\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model) {
        parent::__construct($model);
    }

    public function findByEmail(string $email) {
        return $this->model->where('email', $email)->first();
    }
}