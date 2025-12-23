<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlkoholController;

Route::get('/', function () {
    return redirect('/alkohol');
});

Route::get('/alkohol', [AlkoholController::class, 'index']);
Route::get('/alkohol/create', [AlkoholController::class, 'create']);
Route::post('/alkohol', [AlkoholController::class, 'store']);
Route::get('/alkohol/{id}/edit', [AlkoholController::class, 'edit']);
Route::post('/alkohol/{id}', [AlkoholController::class, 'update']);
Route::get('/alkohol/{id}/delete', [AlkoholController::class, 'destroy']);
