<?php

namespace App\Modules\User\Services;

use App\Modules\User\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserService
{
    protected UserRepositoryInterface $UserRepository;

    public function __construct(UserRepositoryInterface $UserRepository) {
        $this->userRepository = $UserRepository;
    }

    public function registerUser(array $data):mixed {
        $data['password'] = Hash::make($data['password']);
        return $this->userRepository->create($data);
    }

    public function authenticate(array $credentials) : array {
        $user = $this->userRepository->findByEmail($credentials['email']);

        if(!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new Exception('kredensial login tidak valid');
        }

        $token = $user->createToken('OAuth2PassportToken')->accessToken;

        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ];
    }
}