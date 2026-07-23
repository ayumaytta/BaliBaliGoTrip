<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PackageFacility;

class PackageFacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PackageFacility::insert([

            // ===============================
            // Nusa Penida West Tour (ID = 1)
            // ===============================
            [
                'tour_package_id' => 1,
                'facility' => 'Private Hotel Pickup',
            ],
            [
                'tour_package_id' => 1,
                'facility' => 'Fast Boat Ticket',
            ],
            [
                'tour_package_id' => 1,
                'facility' => 'Lunch',
            ],
            [
                'tour_package_id' => 1,
                'facility' => 'English Speaking Driver',
            ],
            [
                'tour_package_id' => 1,
                'facility' => 'Entrance Ticket',
            ],

            // ===============================
            // Ubud Full Day Tour (ID = 2)
            // ===============================
            [
                'tour_package_id' => 2,
                'facility' => 'Private Car',
            ],
            [
                'tour_package_id' => 2,
                'facility' => 'Lunch',
            ],
            [
                'tour_package_id' => 2,
                'facility' => 'Mineral Water',
            ],
            [
                'tour_package_id' => 2,
                'facility' => 'Driver Guide',
            ],

            // ===============================
            // Kintamani Tour (ID = 3)
            // ===============================
            [
                'tour_package_id' => 3,
                'facility' => 'Hotel Pickup',
            ],
            [
                'tour_package_id' => 3,
                'facility' => 'Coffee Plantation Visit',
            ],
            [
                'tour_package_id' => 3,
                'facility' => 'Lunch',
            ],

            // ===============================
            // Uluwatu Tour (ID = 4)
            // ===============================
            [
                'tour_package_id' => 4,
                'facility' => 'Hotel Pickup',
            ],
            [
                'tour_package_id' => 4,
                'facility' => 'Kecak Dance Ticket',
            ],
            [
                'tour_package_id' => 4,
                'facility' => 'Private Car',
            ],

            // ===============================
            // Tanah Lot Tour (ID = 5)
            // ===============================
            [
                'tour_package_id' => 5,
                'facility' => 'Hotel Pickup',
            ],
            [
                'tour_package_id' => 5,
                'facility' => 'Entrance Ticket',
            ],
            [
                'tour_package_id' => 5,
                'facility' => 'Mineral Water',
            ],

        ]);
    }
}