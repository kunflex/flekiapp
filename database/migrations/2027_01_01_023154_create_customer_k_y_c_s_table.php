<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_k_y_c_s', function (Blueprint $table) {
            $table->id();
            $table->string('client_uuid', 36)->nullable()->unique();
            $table->string('customer_id')->nullable()->unique();
            $table->string('fname', 100);
            $table->string('lname', 100);
            $table->date('dob');
            $table->string('gender', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_k_y_c_s');
    }
};