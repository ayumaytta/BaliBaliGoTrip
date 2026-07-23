<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;

class TourPackageController extends Controller
{
    /**
     * Menampilkan semua paket tour
     */
    public function index()
    {
        $packages = TourPackage::where('is_active', true)
            ->with([
                'destination',
                'images',
                'facilities',
                'itineraries'
            ])
            ->get();

        return view('packages.index', compact('packages'));
    }


    /**
     * Menampilkan detail paket tour
     */
    public function show($slug)
    {
        $package = TourPackage::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'destination',
                'images',
                'facilities',
                'itineraries'
            ])
            ->firstOrFail();


        return view('packages.detail', compact('package'));
    }
}