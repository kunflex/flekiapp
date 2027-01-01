<?php

use App\Http\Controllers\CustomerKYC;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {

//     return view('welcome');
// });

Route::get('/', [CustomerKYC::class, 'index'])->name('kyc.index');
Route::post('/', [CustomerKYC::class, 'store'])->name('kyc.store');
Route::get('/{id}', [CustomerKYC::class, 'show'])->name('kyc.show');

require __DIR__.'/api.php';