<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController; 
use App\Http\Controllers\BorrowingController;
 use App\Http\Controllers\DashboardController;

Route::get('/', function () { 
    return redirect()->route('dashboard'); 
}); 

Route::get('/dashboard', [DashboardController::class, 'index']) 
    ->middleware(['auth', 'verified']) 
    ->name('dashboard'); 

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::resource('categories', CategoryController::class);
    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class); 
    Route::resource('borrowings', BorrowingController::class);
});

require __DIR__.'/auth.php';