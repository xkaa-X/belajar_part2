<?php

namespace App\Modules\Kategori\Handlers;

use App\Http\Controllers\Controller;
use App\Modules\Kategori\Services\KategoriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class KategoriHandler extends Controller
{
    protected KategoriService $kategoriService;

    public function __construct(KategoriService $kategoriService) {
        $this->kategoriService = $kategoriService;
    }

    public function index() {
        $kategori = $this->kategoriService->getAllKategoris();
        return response()->json([
            'status' => 'success',
            'data' => $kategori
        ]);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try{
            $kategori = $this->kategoriService->createKategori($validator->validated());
            
            return response()->json([
                'status' => 'success',
                'message' => 'kategori berhasil di tambahkan',
                'data' => $kategori
            ]);
        } catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id) {
        try{
            $kategori = $this->kategoriService->getKategoriById($id);

            return response()->json([
                'status' => 'success',
                'data' => $kategori
            ], 200);

        } catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id) {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori,'. $id
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kategori = $this->kategoriService->updateKategori($id, $validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'kategori berhasil di perbarui',
                'data' => $kategori
            ], 200);
        } catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id) {
        try {
            $this->kategoriService->deleteKategori($id);
            
            return response()->json([
                'status' => 'success',
                'message' => 'kategori berhasil di hapus'
            ], 200);
            
        } catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }
}