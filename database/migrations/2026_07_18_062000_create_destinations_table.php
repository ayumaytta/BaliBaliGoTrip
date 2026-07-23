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
        Schema::create('destinations', function (Blueprint $table) {

            $table->id();

            // Nama destinasi
            $table->string('name');

            // URL SEO
            $table->string('slug')->unique();

            // Foto cover
            $table->string('image')->nullable();

            // Lokasi
            $table->string('location')->nullable();

            // Deskripsi
            $table->longText('description');

            // Google Maps Embed
            $table->text('google_maps')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};