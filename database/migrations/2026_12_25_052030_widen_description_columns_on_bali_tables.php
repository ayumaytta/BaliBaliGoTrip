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
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->longText('description')->nullable()->change();
            $table->longText('destination_stops')->nullable()->change();
            $table->longText('itinerary_text')->nullable()->change();
            $table->longText('included')->nullable()->change();
            $table->longText('excluded')->nullable()->change();
            $table->longText('what_to_bring')->nullable()->change();
            $table->longText('good_to_know')->nullable()->change();
            $table->longText('terms_payment')->nullable()->change();
            $table->longText('terms_conditions')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
        });
    }
};