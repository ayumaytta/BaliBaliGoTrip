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
        Schema::create('tour_packages', function (Blueprint $table) {

        $table->id();

        // Informasi paket
        $table->string('title');
        $table->string('slug')->unique();

        // Relasi destinasi
        $table->foreignId('destination_id')
            ->constrained('destinations')
            ->cascadeOnDelete();

        $table->string('duration');

        // kategori paket
        $table->string('category');

        // harga
        $table->decimal('price',10,2);

        // gambar utama
        $table->string('image');

        // deskripsi
        $table->longText('description');

        // tambahan untuk tampilan UI
        $table->string('badge')->nullable();

        $table->decimal('rating',2,1)
            ->default(0);

        $table->integer('total_reviews')
            ->default(0);


        // maps
        $table->text('google_maps')->nullable();


        // aktif / tidak
        $table->boolean('is_active')
            ->default(true);


        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};