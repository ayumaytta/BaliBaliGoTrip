<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan form booking.
     */
    public function create($slug)
    {
        $package = TourPackage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('booking.create', compact('package'));
    }

    /**
     * Menyimpan data booking.
     */
    public function store(Request $request, $slug)
    {
        $package = TourPackage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'country' => 'nullable|string|max:100',
            'tour_date' => 'required|date',
            'participants' => 'required|integer|min:1',
            'special_request' => 'nullable|string',
        ]);

        Booking::create([
            'tour_package_id' => $package->id,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'country' => $request->country,
            'tour_date' => $request->tour_date,
            'participants' => $request->participants,
            'special_request' => $request->special_request,
            'total_price' => $package->price * $request->participants,
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('packages.detail', $package->slug)
            ->with('success', 'Booking berhasil dikirim.');
    }
}