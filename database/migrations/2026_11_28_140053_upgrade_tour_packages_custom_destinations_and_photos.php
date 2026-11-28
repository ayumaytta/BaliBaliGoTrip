<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('tour_packages', 'custom_destinations')) {
                $table->string('custom_destinations')->nullable()->after('title');
            }
            if (!Schema::hasColumn('tour_packages', 'extra_images')) {
                $table->json('extra_images')->nullable()->after('image');
            }
            if (Schema::hasColumn('tour_packages', 'destination_id')) {
                $table->unsignedBigInteger('destination_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->dropColumn(['custom_destinations', 'extra_images']);
        });
    }
};