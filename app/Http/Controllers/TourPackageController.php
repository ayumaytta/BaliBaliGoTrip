<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;
use App\Models\Setting;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::where('is_active', true)->with('destination')->latest()->get();
        $setting = Setting::first();
        return view('packages.index', compact('packages', 'setting'));
    }

    public function show($slug)
    {
        $package = TourPackage::where('slug', $slug)->where('is_active', true)->with('destination')->firstOrFail();
        $setting = Setting::first();
        return view('packages.detail', compact('package', 'setting'));
    }
}