<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LieuvController;
use App\Http\Controllers\PermissionUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('login');
});


Route::middleware(['auth', 'role:superadmin'])->group(function () {
    
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('users', [PermissionUserController::class, 'users'])->name('users');
    Route::get('users/{id}/bannissement', [PermissionUserController::class, 'bannissement'])->name('users.bannissement');

    Route::post('lieuxV', [LieuvController::class, 'store'])->name('lieuxV.store');
    Route::post('lieuxV/edit', [LieuvController::class, 'update'])->name('lieuxV.update');

    Route::group(['prefix' => 'admin'], function () {
        Route::get('back-off', [AdminController::class, 'index'])->name('admin.index');
        Route::post('back-off/candidats/store', [CandidatController::class, 'store'])->name('candidats.store');
        Route::get('back-off/candidats/{id}/delete', [CandidatController::class, 'delete'])->name('candidats.delete');
    });
    Route::post('/votes/update', [VoteController::class, 'update'])->name('votes.update');
    Route::get('votes/{id}/delete', [VoteController::class, 'delete'])
        ->name('votes.delete');
});

Route::middleware('auth')->group(function () {

    Route::get('/statistiques', [PermissionUserController::class, 'statistiques'])->name('statistiques');
    Route::get('/dashboard', [PermissionUserController::class, 'dashboard'])->name('dashboard');
    Route::post('/votes/store', [VoteController::class, 'store'])->name('votes.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
