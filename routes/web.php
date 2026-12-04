<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DataController;

// Endpoint untuk menampilkan semua data ke Android
Route::get('/data', [DataController::class, 'index']);

// Endpoint untuk menyimpan data baru dari Android ke MySQL
Route::post('/data', [DataController::class, 'store']);
Route::put('/data/{kode}', [DataController::class, 'update']);
Route::delete('/data/{kode}', [DataController::class, 'destroy']);