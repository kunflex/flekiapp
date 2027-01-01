<?php

use App\Http\Controllers\CustomerKYC;
use Illuminate\Support\Facades\Route;

Route::middleware('kyc.token')->post('/kyc', [CustomerKYC::class, 'store']);