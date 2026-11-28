<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\AirportTransfer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('is_active', true)->latest()->take(4)->get();
        $packages     = TourPackage::where('is_active', true)->latest()->take(6)->get();
        $transfers    = AirportTransfer::where('is_active', true)->take(6)->get();
        $galleries    = Gallery::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        $setting      = Setting::first();

        return view('home', compact('destinations', 'packages', 'transfers', 'galleries', 'testimonials', 'setting'));
    }

    public function destinations()
    {
        $destinations = Destination::where('is_active', true)->latest()->get();
        $setting      = Setting::first();
        return view('destinations.index', compact('destinations', 'setting'));
    }

    public function destinationDetail($id)
    {
        $destination = Destination::where('is_active', true)->findOrFail($id);
        $setting     = Setting::first();
        return view('destinations.detail', compact('destination', 'setting'));
    }

    public function airportTransfer()
    {
        $transfers = AirportTransfer::where('is_active', true)->get();
        $setting   = Setting::first();
        return view('airport-transfer', compact('transfers', 'setting'));
    }

    public function galleries()
    {
        $galleries = Gallery::latest()->get();
        $setting   = Setting::first();
        return view('galleries.index', compact('galleries', 'setting'));
    }

    public function reviews()
    {
        $testimonials = Testimonial::latest()->get();
        $setting      = Setting::first();
        return view('reviews.index', compact('testimonials', 'setting'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'rating'  => 'required|integer|min:1|max:5',
            'review'  => 'required|string|max:1000',
        ]);

        Testimonial::create($request->only(['name', 'country', 'rating', 'review']));

        return back()->with('success', 'Thank you! Your review has been published.');
    }
}