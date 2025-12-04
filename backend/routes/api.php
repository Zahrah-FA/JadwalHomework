<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\TugasApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/contoh', [DashboardController::class,'getAll'])->name('contoh');
Route::get('/tugas', [TugasApiController::class, 'index']);
Route::get('/tugas/{id}', [TugasApiController::class, 'show']);
Route::post('/tugas', [TugasApiController::class, 'store']);
Route::put('/tugas/{id}', [TugasApiController::class, 'update']);
Route::delete('/tugas/{id}', [TugasApiController::class, 'destroy']);
