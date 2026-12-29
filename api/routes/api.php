<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware("auth:sanctum")-> group(function () {
    Route::get('/userTest', function (Request $request) {
        return $request->user();
    });
    Route::post('/auth/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
});


Route::get('/userTest', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix("user")-> group(function () {
    Route::get('/', [\App\Http\Controllers\UserController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\UserController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\UserController::class, 'store']);
    Route::put('/{id}', [\App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\UserController::class, 'destroy']);
})->name("user");

Route::prefix("category")-> group(function () {
    Route::get('/', [\App\Http\Controllers\CategoryController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\CategoryController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\CategoryController::class, 'store']);
    Route::put('/{id}', [\App\Http\Controllers\CategoryController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\CategoryController::class, 'destroy']);
    Route::post('/change-img/{id}', [\App\Http\Controllers\CategoryController::class, 'changeImg']);
});

Route::prefix("product")-> group(function () {
    Route::get('/', [\App\Http\Controllers\ProductController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\ProductController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\ProductController::class, 'store']);
    Route::put('/{id}', [\App\Http\Controllers\ProductController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\ProductController::class, 'destroy']);
})->name("product");

Route::prefix("auth")-> group(function () {
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
})->name("auth");
 Route::get('/test', [\App\Http\Controllers\TestController::class, 'index']);
 Route::get('/test/learn', [\App\Http\Controllers\TestController::class, 'learn']);

 Route::prefix("page")-> group(function () {
    Route::get('/', [\App\Http\Controllers\PageController::class, 'index']);
    Route::get('/{title}', [\App\Http\Controllers\PageController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\PageController::class, 'store']);
    Route::put('/{id}', [\App\Http\Controllers\PageController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\PageController::class, 'destroy']);

});

Route::prefix("locale")-> group(function () {
    Route::get('/', [\App\Http\Controllers\LocaleController::class, 'index']);
    Route::get('/show', [\App\Http\Controllers\LocaleController::class, 'show']);
    Route::put('/', [\App\Http\Controllers\LocaleController::class, 'update']);


});

