<?php

use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\GaleriController;
use App\Http\Controllers\Api\PesanController;
use App\Http\Controllers\Api\ProgramKerjaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Public routes: GET endpoints for frontend consumption (no auth required).
| Protected routes: CUD operations require Sanctum authentication.
|
*/

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

// ─── Public Endpoints ────────────────────────────────────────────────────────
Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/{anggota}', [AnggotaController::class, 'show']);

Route::get('/berita', [BeritaController::class, 'index']);
Route::get('/berita/{slug}', [BeritaController::class, 'show']);

Route::get('/program-kerja', [ProgramKerjaController::class, 'index']);
Route::get('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'show']);

Route::get('/galeri', [GaleriController::class, 'index']);
Route::get('/galeri/{galeri}', [GaleriController::class, 'show']);

// ─── Protected Endpoints (Admin CRUD) ────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    // Anggota
    Route::post('/anggota', [AnggotaController::class, 'store']);
    Route::put('/anggota/{anggota}', [AnggotaController::class, 'update']);
    Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy']);

    // Berita
    Route::post('/berita', [BeritaController::class, 'store']);
    Route::put('/berita/{berita}', [BeritaController::class, 'update']);
    Route::delete('/berita/{berita}', [BeritaController::class, 'destroy']);

    // Program Kerja
    Route::post('/program-kerja', [ProgramKerjaController::class, 'store']);
    Route::put('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'update']);
    Route::delete('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'destroy']);

    // Galeri
    Route::post('/galeri', [GaleriController::class, 'store']);
    Route::put('/galeri/{galeri}', [GaleriController::class, 'update']);
    Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy']);
});

// ─── Public Form Submission (Rate Limited) ───────────────────────────────────
Route::post('/pesan', [PesanController::class, 'store'])->middleware('throttle:5,1');
