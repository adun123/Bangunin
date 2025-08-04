<?php



use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\ProductController;

use Illuminate\Support\Facades\Route;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

  



});

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);       // GET all products
    Route::get('/{id}', [ProductController::class, 'show']);    // GET single product
    Route::post('/', [ProductController::class, 'store']);      // CREATE
    Route::post('/{id}', [ProductController::class, 'update']); // UPDATE
    Route::delete('/{id}', [ProductController::class, 'destroy']); // DELETE
});