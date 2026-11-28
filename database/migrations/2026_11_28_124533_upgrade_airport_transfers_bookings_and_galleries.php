<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom origin_area (Area Asal) di airport_transfers & buat vehicle_name nullable
        Schema::table('airport_transfers', function (Blueprint $table) {
            $table->string('origin_area')->default('Ngurah Rai Airport (DPS)')->after('id');
            $table->string('vehicle_name')->nullable()->change();
        });

        // 2. Izinkan bookings mencatat Airport Transfer (tour_package_id nullable + tambah airport_transfer_id)
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('tour_package_id')->nullable()->change();
            $table->foreignId('airport_transfer_id')->nullable()->after('tour_package_id')
                  ->constrained('airport_transfers')->onDelete('cascade');
        });

        // 3. Tambah kolom google_maps & extra_images (JSON) di tabel galleries
        Schema::table('galleries', function (Blueprint $table) {
            $table->text('google_maps')->nullable()->after('description');
            $table->json('extra_images')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('airport_transfers', function (Blueprint $table) {
            $table->dropColumn('origin_area');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('airport_transfer_id');
        });
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['google_maps', 'extra_images']);
        });
    }
};