<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Booking;
use App\Models\AirportTransfer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDestinations     = Destination::count();
        $totalPackages         = TourPackage::count();
        $totalBookings         = Booking::count();
        $totalAirportTransfers = AirportTransfer::count();

        // Khusus menampilkan tamu yang baru booking (status Pending) beserta relasi destination
        $latestBookings = Booking::with(['tourPackage', 'airportTransfer', 'destination'])
            ->where('status', 'Pending')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalDestinations',
            'totalPackages',
            'totalBookings',
            'totalAirportTransfers',
            'latestBookings'
        ));
    }
}