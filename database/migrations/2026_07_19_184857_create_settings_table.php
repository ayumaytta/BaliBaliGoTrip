<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            // Informasi website
            $table->string('site_name');
            $table->string('logo')->nullable();

            // Kontak
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('whatsapp');

            // Media sosial
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();

            // Lokasi
            $table->text('address');
            $table->text('google_maps')->nullable();

            // Tentang perusahaan
            $table->longText('about')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};