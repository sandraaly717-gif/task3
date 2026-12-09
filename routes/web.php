<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::patch('/image', [ImageController::class, 'update'])->name('image.update');
});

Route::middleware(['auth', 'admin'])
->prefix('admin')
->name('admin.')
->group(function () {
   Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
   Route::resource('post', AdminPostController::class);
   Route::resource('category', AdminCategoryController::class);
});

require __DIR__.'/auth.php';
