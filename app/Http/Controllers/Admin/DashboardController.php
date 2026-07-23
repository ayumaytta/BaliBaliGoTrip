<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\TourPackage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalPackages' => TourPackage::count(),
            'totalDestinations' => Destination::count(),
            'totalBookings' => Booking::count(),
            'totalTestimonials' => Testimonial::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'latestBookings' => Booking::latest()->take(5)->get(),
        ]);
    }
}