<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TourPackageController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'tour');
        if (! in_array($type, ['tour', 'activity'], true)) {
            $type = 'tour';
        }

        $packages = TourPackage::with('destination')
            ->where(function ($q) use ($type) {
                if ($type === 'tour') {
                    $q->where('type', 'tour')->orWhereNull('type');
                } else {
                    $q->where('type', 'activity');
                }
            })
            ->latest()
            ->get();

        return view('admin.tour-packages.index', compact('packages', 'type'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'tour');
        if (! in_array($type, ['tour', 'activity'], true)) {
            $type = 'tour';
        }

        return view('admin.tour-packages.create', compact('type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:tour,activity'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'child_price' => ['nullable', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string'],
            'itinerary_text' => ['nullable', 'string'],
            'included' => ['nullable', 'string'],
            'excluded' => ['nullable', 'string'],
            'what_to_bring' => ['nullable', 'string'],
            'good_to_know' => ['nullable', 'string'],
            'terms_payment' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'stops' => ['required', 'array', 'min:1'],
            'stops.*.name' => ['required', 'string', 'max:255'],
            'stops.*.description' => ['nullable', 'string'],
            'stops.*.lat' => ['nullable', 'numeric'],
            'stops.*.lng' => ['nullable', 'numeric'],
            'stops.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->file('image')->store('tour-packages', 'public');

        $stops = [];
        $extraImages = [];
        foreach ($request->input('stops', []) as $idx => $stop) {
            $stopImage = null;
            if ($request->hasFile("stops.$idx.image")) {
                $stopImage = $request->file("stops.$idx.image")->store('tour-stops', 'public');
                $extraImages[] = $stopImage;
            }

            $stops[] = [
                'name' => $stop['name'] ?? '',
                'description' => $stop['description'] ?? '',
                'lat' => $stop['lat'] ?? -8.409518,
                'lng' => $stop['lng'] ?? 115.188919,
                'image' => $stopImage,
            ];
        }

        $type = $validated['type'];

        TourPackage::create([
            'title' => $validated['title'],
            'type' => $type,
            'category' => $type === 'activity' ? 'Bali Activities' : 'Bali Tour Package',
            'badge' => null,
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'child_price' => $validated['child_price'] ?? null,
            'min_pax' => $validated['min_pax'],
            'image' => $imagePath,
            'extra_images' => $extraImages,
            'destination_stops' => $stops,
            'custom_destinations' => collect($stops)->pluck('name')->filter()->implode(', '),
            'description' => $validated['description'],
            'itinerary_text' => $validated['itinerary_text'] ?? null,
            'included' => $validated['included'] ?? null,
            'excluded' => $validated['excluded'] ?? null,
            'what_to_bring' => $validated['what_to_bring'] ?? null,
            'good_to_know' => $validated['good_to_know'] ?? null,
            'terms_payment' => $validated['terms_payment'] ?? null,
            'terms_conditions' => $validated['terms_conditions'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('tour-packages.index', ['type' => $type])
            ->with('success', 'Paket berhasil disimpan.');
    }

    public function edit(TourPackage $tourPackage)
    {
        return view('admin.tour-packages.edit', compact('tourPackage'));
    }

    public function update(Request $request, TourPackage $tourPackage)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:tour,activity'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'child_price' => ['nullable', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string'],
            'itinerary_text' => ['nullable', 'string'],
            'included' => ['nullable', 'string'],
            'excluded' => ['nullable', 'string'],
            'what_to_bring' => ['nullable', 'string'],
            'good_to_know' => ['nullable', 'string'],
            'terms_payment' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'stops' => ['required', 'array', 'min:1'],
            'stops.*.name' => ['required', 'string', 'max:255'],
            'stops.*.description' => ['nullable', 'string'],
            'stops.*.lat' => ['nullable', 'numeric'],
            'stops.*.lng' => ['nullable', 'numeric'],
            'stops.*.existing_image' => ['nullable', 'string'],
            'stops.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $tourPackage->image;
        if ($request->hasFile('image')) {
            if ($imagePath && ! str_starts_with($imagePath, 'http')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('tour-packages', 'public');
        }

        $stops = [];
        $extraImages = [];
        foreach ($request->input('stops', []) as $idx => $stop) {
            $stopImage = $stop['existing_image'] ?? null;
            if ($request->hasFile("stops.$idx.image")) {
                if ($stopImage && ! str_starts_with($stopImage, 'http')) {
                    Storage::disk('public')->delete($stopImage);
                }
                $stopImage = $request->file("stops.$idx.image")->store('tour-stops', 'public');
            }

            if ($stopImage) {
                $extraImages[] = $stopImage;
            }

            $stops[] = [
                'name' => $stop['name'] ?? '',
                'description' => $stop['description'] ?? '',
                'lat' => $stop['lat'] ?? -8.409518,
                'lng' => $stop['lng'] ?? 115.188919,
                'image' => $stopImage,
            ];
        }

        $type = $validated['type'];

        $tourPackage->update([
            'title' => $validated['title'],
            'type' => $type,
            'category' => $type === 'activity' ? 'Bali Activities' : 'Bali Tour Package',
            'badge' => null,
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'child_price' => $validated['child_price'] ?? null,
            'min_pax' => $validated['min_pax'],
            'image' => $imagePath,
            'extra_images' => $extraImages,
            'destination_stops' => $stops,
            'custom_destinations' => collect($stops)->pluck('name')->filter()->implode(', '),
            'description' => $validated['description'],
            'itinerary_text' => $validated['itinerary_text'] ?? null,
            'included' => $validated['included'] ?? null,
            'excluded' => $validated['excluded'] ?? null,
            'what_to_bring' => $validated['what_to_bring'] ?? null,
            'good_to_know' => $validated['good_to_know'] ?? null,
            'terms_payment' => $validated['terms_payment'] ?? null,
            'terms_conditions' => $validated['terms_conditions'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('tour-packages.index', ['type' => $type])
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(TourPackage $tourPackage)
    {
        $type = $tourPackage->type ?? 'tour';
        $tourPackage->delete();

        return redirect()
            ->route('tour-packages.index', ['type' => $type])
            ->with('success', 'Paket berhasil dihapus.');
    }
}