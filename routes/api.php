<?php

use App\Http\Controllers\CustomerKYC;
use Illuminate\Support\Facades\Route;


Route::post('/', [App\Http\Controllers\CustomerKYC::class, 'store'])->name('kyc.store');