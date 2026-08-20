<?php

namespace App\Modules\Kategori\Repositories;

use App\Models\Kategori;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\Kategori\Contracts\KategoriRepositoryInterface;

class KategoriRepository extends BaseRepository implements KategoriRepositoryInterface
{
    public function __construct(Kategori $model) {
        parent::__construct($model);
    }

    public function getAll() {
        return $this->model->with('products')->get();
    }

    public function update(int $id, array $data) {
        $kategori = $this->findById($id);
        if($kategori) {
            $kategori->update($data);
            return $kategori;
        }
        return null;
    }

    public function delete(int $id) {
        $kategori = $this->findById($id);
        if($kategori) {
            return $kategori->delete($id);
        }
        return false;
    }
}