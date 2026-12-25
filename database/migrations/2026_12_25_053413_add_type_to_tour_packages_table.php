<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tour_packages', 'type')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                $table->string('type', 20)->default('tour')->after('title');
            });
        }

        Schema::table('tour_packages', function (Blueprint $table) {
            if (Schema::hasColumn('tour_packages', 'category')) {
                $table->string('category')->nullable()->change();
            }
            if (Schema::hasColumn('tour_packages', 'badge')) {
                $table->string('badge')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('tour_packages', 'type')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};