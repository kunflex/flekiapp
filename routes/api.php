<?php

use App\Http\Controllers\CustomerKYC;
use Illuminate\Support\Facades\Route;


Route::post('/', [CustomerKYC::class, 'store'])->name('kyc.store');