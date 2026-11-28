<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AirportTransfer;
use Illuminate\Http\Request;

class AirportTransferController extends Controller
{
    public function index()
    {
        $transfers = AirportTransfer::latest()->get();
        return view('admin.airport-transfers.index', compact('transfers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'origin_area'    => 'required|string|max:255',
            'area'           => 'required|string|max:255',
            'max_passengers' => 'required|integer|min:1',
            'price'          => 'required|numeric|min:0',
        ]);

        AirportTransfer::create([
            'origin_area'    => $request->origin_area,
            'area'           => $request->area,
            'max_passengers' => $request->max_passengers,
            'price'          => $request->price,
            'is_active'      => true,
        ]);

        return back()->with('success', 'Rute Airport Transfer berhasil ditambahkan!');
    }

    public function destroy(AirportTransfer $airportTransfer)
    {
        $airportTransfer->delete();
        return back()->with('success', 'Data Airport Transfer berhasil dihapus!');
    }
}