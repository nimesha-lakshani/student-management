

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('about', [AdminController::class, 'about'])->name('admin.about');
