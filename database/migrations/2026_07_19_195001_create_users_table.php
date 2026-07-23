<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            // Nama admin
            $table->string('name');

            // Email login
            $table->string('email')->unique();

            // Password
            $table->string('password');

            // Hak akses
            $table->enum('role', [
                'admin'
            ])->default('admin');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};