<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\FontController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\GeneratorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GeneratorController::class, 'index'])->name('home');
Route::get('/generator/{template}', [GeneratorController::class, 'show'])->name('generator.show');
Route::post('/upload-photo', [GeneratorController::class, 'uploadPhoto'])->name('photo.upload');
Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
Route::get('/cards/{card}/download', [CardController::class, 'download'])->name('cards.download');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('templates', TemplateController::class)->except(['show']);
    Route::resource('assets', AssetController::class)->except(['show']);
    Route::resource('fonts', FontController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show', 'create', 'store']);
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('cards', [AdminController::class, 'cards'])->name('cards.index');
    Route::get('cards/{card}/download', [AdminController::class, 'downloadCard'])->name('cards.download');
});
