<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->boolean('allow_under_min_pax')->default(false)->after('min_pax');
            $table->unsignedTinyInteger('under_min_pax_surcharge_percent')->nullable()->after('allow_under_min_pax');
        });
    }

    public function down(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->dropColumn(['allow_under_min_pax', 'under_min_pax_surcharge_percent']);
        });
    }
};