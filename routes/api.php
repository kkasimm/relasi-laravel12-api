<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [UserController::class, 'login']);
Route::post('/register', [UserController::class, 'register']);

Route::middleware('auth:sanctum')->group(function(){
    Route::resource('project', ProjectController::class);
});
// Route::post('/project', [ProjectController::class, 'store']);
// Route::get('/project', [ProjectController::class, 'index']);
// Route::put('/project/{id}', [ProjectController::class, 'update']);
// Route::put('/project/{id}', [ProjectController::class, 'destroy']);