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
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            // Paket tour yang dipilih
            $table->foreignId('tour_package_id')
                  ->constrained('tour_packages')
                  ->onDelete('cascade');

            // Data customer
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('country')->nullable();

            // Detail booking
            $table->date('tour_date');
            $table->integer('participants')->default(1);

            // Permintaan khusus
            $table->text('special_request')->nullable();

            // Total pembayaran
            $table->decimal('total_price', 12, 2);

            // Status booking
            $table->enum('status', [
                'Pending',
                'Confirmed',
                'Completed',
                'Cancelled'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};