<?php

use App\Http\Controllers\Admin\Portofolio\AdminPortoDashboard;
use App\Http\Controllers\Client\Portofolio\ClientPortoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/portofolio/adityabriansalsabil', [ClientPortoController::class, 'index'])->name('client.portofolio');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'd3v3l0p3r_ad1ty4br14n_porto'])->group(function () {

    Route::controller(AdminPortoDashboard::class)->group(function () {
        Route::get('dashboard-portofolio', 'index')->name('dashboard.porto');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
