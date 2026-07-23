<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil destinasi aktif
        $destinations = Destination::where('is_active', true)
            ->get();

        // Ambil paket tour aktif
        $packages = TourPackage::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        // Ambil gallery
        $galleries = Gallery::latest()
            ->take(6)
            ->get();

        // Ambil testimonial
        $testimonials = Testimonial::latest()
            ->take(6)
            ->get();

        // Ambil setting website
        $setting = Setting::first();


        return view('home', compact(
            'destinations',
            'packages',
            'galleries',
            'testimonials',
            'setting'
        ));
    }
}