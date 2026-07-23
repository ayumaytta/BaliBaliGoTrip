<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourPackage;

class TourPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TourPackage::insert([

            [
                'title' => 'Nusa Penida West Tour',
                'slug' => 'nusa-penida-west-tour',
                'destination_id' => 2,
                'duration' => 'Full Day',
                'category' => 'Island Tour',
                'price' => 850000,
                'image' => 'packages/nusa-penida-west.jpg',
                'description' => 'Jelajahi destinasi terbaik di Nusa Penida seperti Kelingking Beach, Broken Beach, Angel Billabong, dan Crystal Bay.',
                'badge' => 'Best Seller',
                'rating' => 4.9,
                'total_reviews' => 285,
                'google_maps' => null,
                'is_active' => true,
            ],

            [
                'title' => 'Ubud Full Day Tour',
                'slug' => 'ubud-full-day-tour',
                'destination_id' => 1,
                'duration' => 'Full Day',
                'category' => 'Culture',
                'price' => 700000,
                'image' => 'packages/ubud-tour.jpg',
                'description' => 'Nikmati keindahan Ubud mulai dari Monkey Forest, Tegallalang Rice Terrace, hingga Tirta Empul.',
                'badge' => 'Popular',
                'rating' => 4.8,
                'total_reviews' => 190,
                'google_maps' => null,
                'is_active' => true,
            ],

            [
                'title' => 'Kintamani Volcano Tour',
                'slug' => 'kintamani-volcano-tour',
                'destination_id' => 3,
                'duration' => '10 Hours',
                'category' => 'Nature',
                'price' => 750000,
                'image' => 'packages/kintamani-tour.jpg',
                'description' => 'Nikmati panorama Gunung Batur, Danau Batur, dan desa-desa tradisional Bali.',
                'badge' => null,
                'rating' => 4.8,
                'total_reviews' => 150,
                'google_maps' => null,
                'is_active' => true,
            ],

            [
                'title' => 'Uluwatu Sunset Tour',
                'slug' => 'uluwatu-sunset-tour',
                'destination_id' => 4,
                'duration' => 'Half Day',
                'category' => 'Sunset',
                'price' => 650000,
                'image' => 'packages/uluwatu-tour.jpg',
                'description' => 'Nikmati sunset di Pura Uluwatu dan pertunjukan Tari Kecak yang terkenal.',
                'badge' => 'Favorite',
                'rating' => 4.9,
                'total_reviews' => 240,
                'google_maps' => null,
                'is_active' => true,
            ],

            [
                'title' => 'Tanah Lot Sunset Tour',
                'slug' => 'tanah-lot-sunset-tour',
                'destination_id' => 5,
                'duration' => 'Half Day',
                'category' => 'Temple',
                'price' => 550000,
                'image' => 'packages/tanah-lot-tour.jpg',
                'description' => 'Kunjungi Pura Tanah Lot yang ikonik dengan panorama matahari terbenam yang indah.',
                'badge' => null,
                'rating' => 4.7,
                'total_reviews' => 175,
                'google_maps' => null,
                'is_active' => true,
            ],

        ]);
    }
}