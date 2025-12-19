<?php

use App\Modules\Category\Controllers\CategoryController;
use App\Modules\Test\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| Test Module Routes
|--------------------------------------------------------------------------
*/
Route::prefix('test')->group(function () {
    Route::apiResource('tasks', TaskController::class);
});

Route::apiResource('categories', CategoryController::class);
