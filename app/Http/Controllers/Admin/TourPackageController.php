<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::latest()->get();
        return view('admin.tour-packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.tour-packages.create');
    }

    private function validationMessages(): array
    {
        return [
            'title.required'         => 'Judul paket tour wajib diisi.',
            'stops.required'         => 'Minimal harus ada 1 destinasi yang dikunjungi.',
            'stops.*.name.required'  => 'Nama setiap destinasi wajib diisi.',
            'stops.*.image.image'    => 'File foto destinasi harus berupa gambar yang valid.',
            'stops.*.image.mimes'    => 'Format foto destinasi harus berupa: jpg, jpeg, png, atau webp.',
            'stops.*.image.max'      => 'Ukuran foto setiap destinasi maksimal 5 MB.',
            'duration.required'      => 'Durasi tour wajib diisi.',
            'category.required'      => 'Kategori tour wajib diisi.',
            'price.required'         => 'Harga dewasa (Adult) paket wajib diisi.',
            'child_price.numeric'    => 'Harga anak (Child) harus berupa angka.',
            'min_pax.required'       => 'Minimal booking (pax) wajib diisi.',
            'min_pax.min'            => 'Minimal booking minimal 1 pax.',
            'image.required'         => 'Foto utama paket tour wajib diunggah.',
            'image.image'            => 'File foto utama harus berupa gambar yang valid.',
            'image.mimes'            => 'Format foto utama harus berupa: jpg, jpeg, png, atau webp.',
            'image.max'              => 'Ukuran foto utama maksimal 5 MB.',
        ];
    }

    private function processStops(Request $request): array
    {
        $cleanStops  = [];
        $extraImages = [];

        foreach ($request->input('stops', []) as $idx => $stop) {
            $name = trim($stop['name'] ?? '');
            if (empty($name)) {
                continue;
            }

            $imagePath = $stop['existing_image'] ?? null;

            if ($request->hasFile("stops.{$idx}.image")) {
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("stops.{$idx}.image")->store('packages', 'public');
            }

            if ($imagePath) {
                $extraImages[] = $imagePath;
            }

            $cleanStops[] = [
                'name'        => $name,
                'description' => trim($stop['description'] ?? ''),
                'lat'         => trim($stop['lat'] ?? '-8.409518'),
                'lng'         => trim($stop['lng'] ?? '115.188919'),
                'image'       => $imagePath,
            ];
        }

        return [$cleanStops, $extraImages];
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'stops'               => ['required', 'array', 'min:1'],
            'stops.*.name'        => ['required', 'string', 'max:255'],
            'stops.*.description' => ['nullable', 'string', 'max:1000'],
            'stops.*.lat'         => ['nullable', 'string'],
            'stops.*.lng'         => ['nullable', 'string'],
            'stops.*.image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration'            => ['required', 'string', 'max:100'],
            'category'            => ['required', 'string', 'max:100'],
            'price'               => ['required', 'numeric', 'min:0'],
            'child_price'         => ['nullable', 'numeric', 'min:0'],
            'min_pax'             => ['required', 'integer', 'min:1'],
            'badge'               => ['nullable', 'string', 'max:100'],
            'description'         => ['required', 'string'],
            'itinerary_text'      => ['nullable', 'string'],
            'included'            => ['nullable', 'string'],
            'excluded'            => ['nullable', 'string'],
            'what_to_bring'       => ['nullable', 'string'],
            'good_to_know'        => ['nullable', 'string'],
            'terms_payment'       => ['nullable', 'string'],
            'terms_conditions'    => ['nullable', 'string'],
            'image'               => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], $this->validationMessages());

        [$cleanStops, $extraPaths] = $this->processStops($request);
        $summaryNames = implode(', ', array_column($cleanStops, 'name'));

        $mainImage = $request->file('image')->store('packages', 'public');

        TourPackage::create([
            'title'               => $request->title,
            'slug'                => Str::slug($request->title) . '-' . Str::random(4),
            'custom_destinations' => $summaryNames,
            'destination_stops'   => $cleanStops,
            'duration'            => $request->duration,
            'category'            => $request->category,
            'price'               => $request->price,
            'child_price'         => $request->filled('child_price') ? $request->child_price : null,
            'min_pax'             => $request->min_pax,
            'badge'               => $request->badge,
            'description'         => $request->description,
            'itinerary_text'      => $request->itinerary_text,
            'included'            => $request->included,
            'excluded'            => $request->excluded,
            'what_to_bring'       => $request->what_to_bring,
            'good_to_know'        => $request->good_to_know,
            'terms_payment'       => $request->terms_payment,
            'terms_conditions'    => $request->terms_conditions,
            'image'               => $mainImage,
            'extra_images'        => $extraPaths,
            'is_active'           => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('tour-packages.index')->with('success', 'Paket tour berhasil ditambahkan!');
    }

    public function edit(TourPackage $tourPackage)
    {
        return view('admin.tour-packages.edit', compact('tourPackage'));
    }

    public function update(Request $request, TourPackage $tourPackage)
    {
        $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'stops'               => ['required', 'array', 'min:1'],
            'stops.*.name'        => ['required', 'string', 'max:255'],
            'stops.*.description' => ['nullable', 'string', 'max:1000'],
            'stops.*.lat'         => ['nullable', 'string'],
            'stops.*.lng'         => ['nullable', 'string'],
            'stops.*.image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration'            => ['required', 'string', 'max:100'],
            'category'            => ['required', 'string', 'max:100'],
            'price'               => ['required', 'numeric', 'min:0'],
            'child_price'         => ['nullable', 'numeric', 'min:0'],
            'min_pax'             => ['required', 'integer', 'min:1'],
            'badge'               => ['nullable', 'string', 'max:100'],
            'description'         => ['required', 'string'],
            'itinerary_text'      => ['nullable', 'string'],
            'included'            => ['nullable', 'string'],
            'excluded'            => ['nullable', 'string'],
            'what_to_bring'       => ['nullable', 'string'],
            'good_to_know'        => ['nullable', 'string'],
            'terms_payment'       => ['nullable', 'string'],
            'terms_conditions'    => ['nullable', 'string'],
            'image'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], $this->validationMessages());

        [$cleanStops, $extraPaths] = $this->processStops($request);
        $summaryNames = implode(', ', array_column($cleanStops, 'name'));

        $data = [
            'title'               => $request->title,
            'custom_destinations' => $summaryNames,
            'destination_stops'   => $cleanStops,
            'duration'            => $request->duration,
            'category'            => $request->category,
            'price'               => $request->price,
            'child_price'         => $request->filled('child_price') ? $request->child_price : null,
            'min_pax'             => $request->min_pax,
            'badge'               => $request->badge,
            'description'         => $request->description,
            'itinerary_text'      => $request->itinerary_text,
            'included'            => $request->included,
            'excluded'            => $request->excluded,
            'what_to_bring'       => $request->what_to_bring,
            'good_to_know'        => $request->good_to_know,
            'terms_payment'       => $request->terms_payment,
            'terms_conditions'    => $request->terms_conditions,
            'extra_images'        => $extraPaths,
            'is_active'           => $request->has('is_active') ? 1 : 0,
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
        if (is_array($tourPackage->extra_images)) {
            foreach ($tourPackage->extra_images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }
        $tourPackage->delete();

        return redirect()->route('tour-packages.index')->with('success', 'Paket tour berhasil dihapus!');
    }
}