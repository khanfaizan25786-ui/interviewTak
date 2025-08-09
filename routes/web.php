<?php

use App\Http\Controllers\{ProfileController,CompanyController};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->middleware(['auth', 'verified']);


Route::get('/dashboard', function () {
    return view('index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::controller(CompanyController::class)->group(function () {
        Route::get('create-company','addOrEdit')->name('company.create');
        Route::post('store-company','createOrupdate')->name('companies.store');
        Route::DELETE('delete-company','delete')->name('companies.delete');
        Route::get('active-decative-company/{id}','switch')->name('companies.swith');
    });
});

require __DIR__.'/auth.php';
