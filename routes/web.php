<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GymController;
use App\Http\Controllers\AdminController;


Route::get('/', [GymController::class, 'index'])->name('home');
Route::post('/login', [GymController::class, 'login'])->name('login');
Route::post('/logout', [GymController::class, 'logout'])->name('logout');

Route::prefix('api')->group(function () {
    Route::get('/dashboard', [GymController::class, 'dashboardData']);
    Route::get('/kelas', [GymController::class, 'getKelas']);
    Route::post('/kelas/{id}/daftar', [GymController::class, 'daftarKelas']);
    Route::delete('/pendaftaran/{id}', [GymController::class, 'batalKelas']);
    Route::get('/pendaftaran', [GymController::class, 'getPendaftaran']);
    Route::post('/latihan', [GymController::class, 'simpanLatihan']);
    Route::get('/latihan', [GymController::class, 'getLatihan']);
    Route::delete('/latihan/{id}', [GymController::class, 'hapusLatihan']);
    Route::get('/member', [GymController::class, 'currentMember']);
});


Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin/check-auth', [AdminController::class, 'checkAuth']);

Route::prefix('admin/api')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    
    // Member Management
    Route::get('/members', [AdminController::class, 'getMembers']);
    Route::post('/members', [AdminController::class, 'addMember']);
    Route::put('/members/{id}', [AdminController::class, 'updateMember']);
    Route::delete('/members/{id}', [AdminController::class, 'deleteMember']);
    
    // Trainer Management
    Route::get('/trainers', [AdminController::class, 'getTrainers']);
    Route::post('/trainers', [AdminController::class, 'addTrainer']);
    Route::put('/trainers/{id}', [AdminController::class, 'updateTrainer']);
    Route::delete('/trainers/{id}', [AdminController::class, 'deleteTrainer']);
    
    // Class Management
    Route::get('/kelas', [AdminController::class, 'getKelas']);
    Route::post('/kelas', [AdminController::class, 'addKelas']);
    Route::put('/kelas/{id}', [AdminController::class, 'updateKelas']);
    Route::delete('/kelas/{id}', [AdminController::class, 'deleteKelas']);
});