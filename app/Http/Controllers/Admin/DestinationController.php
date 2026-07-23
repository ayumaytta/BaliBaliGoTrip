<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::latest()->get();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);

        Destination::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => null,
            'google_maps' => null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('destinations.index')
            ->with('success', 'Destination berhasil ditambahkan.');
    }

    public function show(Destination $destination)
    {
        //
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);

        $destination->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()
            ->route('destinations.index')
            ->with('success', 'Destination berhasil diupdate.');
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();

        return redirect()
            ->route('destinations.index')
            ->with('success', 'Destination berhasil dihapus.');
    }
}