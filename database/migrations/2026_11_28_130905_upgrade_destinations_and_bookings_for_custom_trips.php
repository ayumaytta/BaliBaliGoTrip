<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            if (!Schema::hasColumn('destinations', 'slug')) {
                $table->string('slug')->nullable()->after('name');
            }
            if (!Schema::hasColumn('destinations', 'extra_images')) {
                $table->json('extra_images')->nullable()->after('image');
            }
            if (!Schema::hasColumn('destinations', 'google_maps')) {
                $table->text('google_maps')->nullable()->after('description');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'destination_id')) {
                $table->foreignId('destination_id')->nullable()->after('airport_transfer_id')
                      ->constrained('destinations')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn(['slug', 'extra_images', 'google_maps']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('destination_id');
        });
    }
};