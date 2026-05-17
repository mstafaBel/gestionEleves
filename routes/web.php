<?php

use App\Http\Controllers\EleveController;
use App\Models\Eleve;
use Illuminate\Support\Facades\Route;

// Route::get('/eleves', [EleveController::class, 'index'])->name('eleves.index');
// Route::get('/eleves/edit/{id}', [EleveController::class, 'edit'])->name('eleves.edit');
// Route::get('/eleves/show/{id}', [EleveController::class, 'show'])->name('eleves.show');
// Route::get('/eleves/destroy/{id}', [EleveController::class, 'destroy'])->name('eleves.destroy');
// Route::put('/eleves/update/{eleve}', [EleveController::class, 'update'])->name('eleves.update');

Route::resource('eleves', EleveController::class);
