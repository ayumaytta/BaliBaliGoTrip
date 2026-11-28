<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah deskripsi di tabel galleries
        Schema::table('galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('galleries', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
        });

        // 2. Tambah foto background hero di tabel settings
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('logo');
            }
        });

        // 3. Buat tabel airport_transfers
        Schema::create('airport_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_name'); // Contoh: Avanza / Hiace / Alphard
            $table->string('area'); // Contoh: Kuta, Seminyak, Ubud, Canggu
            $table->integer('max_passengers')->default(4);
            $table->decimal('price', 12, 2);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('description');
        });
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('hero_image');
        });
        Schema::dropIfExists('airport_transfers');
    }
};