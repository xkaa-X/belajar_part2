<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Modules\User\Handlers\UserHandler;
use App\Modules\Product\Handlers\ProductHandler;
use App\Modules\Kategori\Handlers\KategoriHandler;

Route::prefix('v1')->group(function () {
    Route::post('/register', [UserHandler::class, 'register']);
    Route::post('/login', [UserHandler::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [UserHandler::class, 'me']);

        Route::get('/products', [ProductHandler::class, 'index']);
        Route::get('/products/{id}', [ProductHandler::class, 'show']);

        Route::get('/kategori', [KategoriHandler::class, 'index']);
        Route::get('/kategori/{id}', [KategoriHandler::class, 'show']);
        
        Route::middleware('admin')->group(function () {
            Route::post('/products', [ProductHandler::class, 'store']);
            Route::put('/products/{id}', [ProductHandler::class, 'update']);
            Route::delete('/products/{id}', [ProductHandler::class, 'destroy']);

            Route::post('/kategori', [KategoriHandler::class, 'store']);
            Route::put('/kategori/{id}', [KategoriHandler::class, 'update']);
            Route::delete('/kategori/{id}', [KategoriHandler::class, 'destroy']);
        });
    });

});

