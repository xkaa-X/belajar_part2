<?php

namespace App\Modules\User\Handlers;

use App\Http\Controllers\Controller;
use App\Modules\User\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class UserHandler extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService) {
        $this->userService = $userService;
    }

    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $user = $this->userService->registerUser($validator->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Registrasi pengguna berhasil',
                'data' => $user
            ],201);
        }catch (Exception $e) {
            return response()->json([
                'status' => 'errors',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->userService->authenticate($validator->validated());
            
            return response()->json([
                'status' => 'success',
                'message' => 'login berhasil',
                'data' => $result
            ], 200);

        }catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function me(Request $request) {
        return response()->json([
            'status' => 'success',
            'message' => 'Lihat data profil anda',
            'data' => $request->user()
        ], 200);
    }
}