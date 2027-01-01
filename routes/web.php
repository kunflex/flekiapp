<?php

use App\Http\Controllers\CustomerKYC;
use Illuminate\Support\Facades\Route;


Route::get('/',      [CustomerKYC::class, 'index'])->name('kyc.index');
Route::post('/kyc',     [CustomerKYC::class, 'store'])->name('kyc.store');
Route::get('/kyc/{id}', [CustomerKYC::class, 'show'])->name('kyc.show');
