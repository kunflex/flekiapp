<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {

//     return view('welcome');
// });

Route::get('/', [App\Http\Controllers\CustomerKYC::class, 'index'])->name('kyc.index');
Route::post('/', [App\Http\Controllers\CustomerKYC::class, 'store'])->name('kyc.store');
Route::get('/{id}', [App\Http\Controllers\CustomerKYC::class, 'show'])->name('kyc.show');

require __DIR__.'/api.php';