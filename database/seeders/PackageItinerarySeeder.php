<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PackageItinerary;

class PackageItinerarySeeder extends Seeder
{
    public function run(): void
    {
        PackageItinerary::insert([

            // Nusa Penida West Tour
            [
                'tour_package_id' => 1,
                'time' => '08:00:00',
                'activity' => 'Penjemputan di hotel dan perjalanan menuju pelabuhan',
                'sort_order' => 1,
            ],

            [
                'tour_package_id' => 1,
                'time' => '10:30:00',
                'activity' => 'Mengunjungi Kelingking Beach',
                'sort_order' => 2,
            ],

            [
                'tour_package_id' => 1,
                'time' => '13:00:00',
                'activity' => 'Makan siang dan mengunjungi Broken Beach',
                'sort_order' => 3,
            ],

            [
                'tour_package_id' => 1,
                'time' => '15:30:00',
                'activity' => 'Mengunjungi Angel Billabong dan perjalanan kembali',
                'sort_order' => 4,
            ],


            // Ubud Full Day Tour
            [
                'tour_package_id' => 2,
                'time' => '08:30:00',
                'activity' => 'Mengunjungi Monkey Forest Ubud',
                'sort_order' => 1,
            ],

            [
                'tour_package_id' => 2,
                'time' => '11:00:00',
                'activity' => 'Mengunjungi Tegallalang Rice Terrace',
                'sort_order' => 2,
            ],

            [
                'tour_package_id' => 2,
                'time' => '14:00:00',
                'activity' => 'Mengunjungi Tirta Empul Temple',
                'sort_order' => 3,
            ],


            // Kintamani
            [
                'tour_package_id' => 3,
                'time' => '09:00:00',
                'activity' => 'Melihat panorama Gunung Batur dan Danau Batur',
                'sort_order' => 1,
            ],


            // Uluwatu
            [
                'tour_package_id' => 4,
                'time' => '16:00:00',
                'activity' => 'Mengunjungi Pura Uluwatu',
                'sort_order' => 1,
            ],

            [
                'tour_package_id' => 4,
                'time' => '18:00:00',
                'activity' => 'Menonton Tari Kecak Sunset',
                'sort_order' => 2,
            ],


            // Tanah Lot
            [
                'tour_package_id' => 5,
                'time' => '16:30:00',
                'activity' => 'Mengunjungi Pura Tanah Lot',
                'sort_order' => 1,
            ],

            [
                'tour_package_id' => 5,
                'time' => '18:00:00',
                'activity' => 'Menikmati pemandangan sunset',
                'sort_order' => 2,
            ],

        ]);
    }
}