<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'rating'  => 'required|integer|min:1|max:5',
            'review'  => 'required|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('testimonials', 'public')
            : null;

        Testimonial::create([
            'name'    => $request->name,
            'country' => $request->country,
            'rating'  => $request->rating,
            'review'  => $request->review,
            'photo'   => $photoPath,
        ]);

        return back()->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->photo && Storage::disk('public')->exists($testimonial->photo)) {
            Storage::disk('public')->delete($testimonial->photo);
        }
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus!');
    }
}