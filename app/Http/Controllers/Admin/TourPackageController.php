<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::with('destination')->latest()->get();
        return view('admin.tour-packages.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('admin.tour-packages.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'duration'       => 'required|string|max:100',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'image'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'    => 'required|string',
            'badge'          => 'nullable|string|max:50',
        ]);

        $imagePath = $request->file('image')->store('packages', 'public');

        TourPackage::create([
            'title'          => $request->title,
            'slug'           => Str::slug($request->title) . '-' . Str::random(4),
            'destination_id' => $request->destination_id,
            'duration'       => $request->duration,
            'category'       => $request->category,
            'price'          => $request->price,
            'image'          => $imagePath,
            'description'    => $request->description,
            'badge'          => $request->badge,
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('tour-packages.index')->with('success', 'Paket tour berhasil ditambahkan!');
    }

    public function edit(TourPackage $tourPackage)
    {
        $destinations = Destination::all();
        return view('admin.tour-packages.edit', compact('tourPackage', 'destinations'));
    }

    public function update(Request $request, TourPackage $tourPackage)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'duration'       => 'required|string|max:100',
            'category'       => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'    => 'required|string',
            'badge'          => 'nullable|string|max:50',
        ]);

        $data = [
            'title'          => $request->title,
            'destination_id' => $request->destination_id,
            'duration'       => $request->duration,
            'category'       => $request->category,
            'price'          => $request->price,
            'description'    => $request->description,
            'badge'          => $request->badge,
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            if ($tourPackage->image && Storage::disk('public')->exists($tourPackage->image)) {
                Storage::disk('public')->delete($tourPackage->image);
            }
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        $tourPackage->update($data);

        return redirect()->route('tour-packages.index')->with('success', 'Paket tour berhasil diperbarui!');
    }

    public function destroy(TourPackage $tourPackage)
    {
        if ($tourPackage->image && Storage::disk('public')->exists($tourPackage->image)) {
            Storage::disk('public')->delete($tourPackage->image);
        }
        $tourPackage->delete();

        return redirect()->route('tour-packages.index')->with('success', 'Paket tour berhasil dihapus!');
    }
}