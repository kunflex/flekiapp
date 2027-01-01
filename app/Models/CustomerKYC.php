<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerKYC extends Model
{
    protected $table = 'customer_k_y_c_s';
     protected $fillable = [
        'client_uuid',
        'customer_id',
        'fname',
        'lname',
        'dob',
        'gender',
    ];

    protected $casts = [
        'dob' => 'date:Y-m-d',
    ];
}
