<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->name('submit');
Route::get('/', [FormController::class, 'submitPage'])->name('submitPage');
Route::post('/', [FormController::class, 'submit'])->name('submit');
