<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/hobi', [HomeController::class, 'hobi'])->name('hobi');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/biodata_function', [HomeController::class, 'biodata'])->name('biodata_function');
Route::get('/biodata/create', [HomeController::class, 'createBiodata'])->name('biodata.create');
Route::post('/biodata', [HomeController::class, 'storeBiodata'])->name('biodata.store');
Route::delete('/biodata/delete-all', [HomeController::class, 'destroyAllBiodata'])->name('biodata.destroyAll');
Route::get('/biodata/{biodata}', [HomeController::class, 'showBiodata'])->name('biodata.show');
Route::get('/biodata/{biodata}/edit', [HomeController::class, 'editBiodata'])->name('biodata.edit');
Route::put('/biodata/{biodata}', [HomeController::class, 'updateBiodata'])->name('biodata.update');
Route::delete('/biodata/{biodata}', [HomeController::class, 'destroyBiodata'])->name('biodata.destroy');
