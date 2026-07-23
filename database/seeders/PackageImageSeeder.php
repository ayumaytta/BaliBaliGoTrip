<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PackageImage;

class PackageImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PackageImage::insert([

            // Nusa Penida West Tour
            [
                'tour_package_id' => 1,
                'image' => 'packages/nusa-penida-1.jpg',
                'caption' => 'Kelingking Beach',
            ],

            [
                'tour_package_id' => 1,
                'image' => 'packages/nusa-penida-2.jpg',
                'caption' => 'Broken Beach',
            ],


            // Ubud Full Day Tour
            [
                'tour_package_id' => 2,
                'image' => 'packages/ubud-1.jpg',
                'caption' => 'Tegallalang Rice Terrace',
            ],

            [
                'tour_package_id' => 2,
                'image' => 'packages/ubud-2.jpg',
                'caption' => 'Monkey Forest Ubud',
            ],


            // Kintamani Volcano Tour
            [
                'tour_package_id' => 3,
                'image' => 'packages/kintamani-1.jpg',
                'caption' => 'Gunung Batur',
            ],

            [
                'tour_package_id' => 3,
                'image' => 'packages/kintamani-2.jpg',
                'caption' => 'Danau Batur',
            ],


            // Uluwatu Sunset Tour
            [
                'tour_package_id' => 4,
                'image' => 'packages/uluwatu-1.jpg',
                'caption' => 'Pura Uluwatu',
            ],

            [
                'tour_package_id' => 4,
                'image' => 'packages/uluwatu-2.jpg',
                'caption' => 'Tari Kecak',
            ],


            // Tanah Lot Sunset Tour
            [
                'tour_package_id' => 5,
                'image' => 'packages/tanah-lot-1.jpg',
                'caption' => 'Pura Tanah Lot',
            ],

            [
                'tour_package_id' => 5,
                'image' => 'packages/tanah-lot-2.jpg',
                'caption' => 'Sunset Tanah Lot',
            ],

        ]);
    }
}