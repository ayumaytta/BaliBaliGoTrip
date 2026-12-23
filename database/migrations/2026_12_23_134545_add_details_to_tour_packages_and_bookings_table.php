<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('tour_packages', 'child_price')) {
                $table->integer('child_price')->nullable()->after('price');
            }
            if (!Schema::hasColumn('tour_packages', 'min_pax')) {
                $table->integer('min_pax')->default(1)->after('child_price');
            }
            if (!Schema::hasColumn('tour_packages', 'included')) {
                $table->text('included')->nullable();
            }
            if (!Schema::hasColumn('tour_packages', 'excluded')) {
                $table->text('excluded')->nullable();
            }
            if (!Schema::hasColumn('tour_packages', 'what_to_bring')) {
                $table->text('what_to_bring')->nullable();
            }
            if (!Schema::hasColumn('tour_packages', 'good_to_know')) {
                $table->text('good_to_know')->nullable();
            }
            if (!Schema::hasColumn('tour_packages', 'terms_payment')) {
                $table->text('terms_payment')->nullable();
            }
            if (!Schema::hasColumn('tour_packages', 'terms_conditions')) {
                $table->text('terms_conditions')->nullable();
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'adults')) {
                $table->integer('adults')->default(1)->after('participants');
            }
            if (!Schema::hasColumn('bookings', 'children')) {
                $table->integer('children')->default(0)->after('adults');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $cols = [
                'child_price', 'min_pax', 'included', 'excluded',
                'what_to_bring', 'good_to_know',
                'terms_payment', 'terms_conditions'
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('tour_packages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            $cols = ['adults', 'children'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};