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
    Schema::create('package_images', function (Blueprint $table) {

        $table->id();

        // Relasi ke paket tour
        $table->foreignId('tour_package_id')
              ->constrained('tour_packages')
              ->onDelete('cascade');

        // Nama file gambar
        $table->string('image');

        // Caption gambar
        $table->string('caption')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_images');
    }
};
