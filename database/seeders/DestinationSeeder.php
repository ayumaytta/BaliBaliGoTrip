<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Destination::insert([

            [
                'name' => 'Ubud',
                'slug' => 'ubud',
                'image' => 'destinations/ubud.jpg',
                'description' => 'Ubud merupakan pusat seni dan budaya Bali yang terkenal dengan sawah terasering, pura, dan suasana alam yang asri.',
                'google_maps' => 'https://maps.google.com',
                'is_active' => true,
            ],

            [
                'name' => 'Nusa Penida',
                'slug' => 'nusa-penida',
                'image' => 'destinations/nusa-penida.jpg',
                'description' => 'Pulau eksotis dengan pantai bertebing tinggi, air laut jernih, dan spot snorkeling terbaik di Bali.',
                'google_maps' => 'https://maps.google.com',
                'is_active' => true,
            ],

            [
                'name' => 'Kintamani',
                'slug' => 'kintamani',
                'image' => 'destinations/kintamani.jpg',
                'description' => 'Kawasan pegunungan dengan pemandangan Gunung Batur dan Danau Batur yang sangat indah.',
                'google_maps' => 'https://maps.google.com',
                'is_active' => true,
            ],

            [
                'name' => 'Uluwatu',
                'slug' => 'uluwatu',
                'image' => 'destinations/uluwatu.jpg',
                'description' => 'Destinasi terkenal dengan Pura Uluwatu, tebing tinggi, dan pertunjukan Tari Kecak saat matahari terbenam.',
                'google_maps' => 'https://maps.google.com',
                'is_active' => true,
            ],

            [
                'name' => 'Tanah Lot',
                'slug' => 'tanah-lot',
                'image' => 'destinations/tanah-lot.jpg',
                'description' => 'Pura laut paling ikonik di Bali yang menawarkan panorama sunset yang menakjubkan.',
                'google_maps' => 'https://maps.google.com',
                'is_active' => true,
            ],

        ]);
    }
}