<?php

namespace App\Modules\Kategori\Services;

use App\Modules\Kategori\Contracts\KategoriRepositoryInterface;
use Exception;

class KategoriService
{
    protected KategoriRepositoryInterface $kategoriRepository;

    public function __construct(KategoriRepositoryInterface $kategoriRepository) {
        $this->kategoriRepository = $kategoriRepository;
    }

    public function getAllKategoris() {
        return $this->kategoriRepository->getAll();
    }

    public function getKategoriById(int $id) {
        $kategori = $this->kategoriRepository->findById($id);
        if(!$kategori) {
            throw new Exception('Kategori tidak di temukan.', 404);
        }
        return $kategori;
    }

    public function createKategori(array $data) {
        return $this->kategoriRepository->create($data);
    }

    public function updateKategori(int $id, array $data) {
        $kategori = $this->kategoriRepository->update($id, $data);
        if(!$kategori) {
            throw new Exception('gagal memperbarui data, kategori tidak ditemukan', 404);
        }
        return $kategori;
    }

    public function deleteKategori(int $id) {
        $deleted = $this->kategoriRepository->delete($id);
        
        if(!$deleted) {
            throw new Exception('gagal menghapus, kategori tidak di temukan', 404);
        }

        return true;
    }
}