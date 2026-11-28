<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

    private function validationMessages(): array
    {
        return [
            'name.required'          => 'Nama destinasi wajib diisi.',
            'image.required'         => 'Foto utama destinasi wajib diunggah.',
            'image.image'            => 'File foto utama harus berupa gambar yang valid.',
            'image.mimes'            => 'Format foto utama harus berupa: jpg, jpeg, png, atau webp.',
            'image.max'              => 'Ukuran foto utama maksimal 5 MB.',
            'extra_images.*.image'   => 'Semua file foto tambahan harus berupa gambar yang valid.',
            'extra_images.*.mimes'   => 'Format foto tambahan harus berupa: jpg, jpeg, png, atau webp.',
            'extra_images.*.max'     => 'Ukuran setiap foto tambahan maksimal 5 MB.',
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'google_maps'    => ['nullable', 'string'],
            'image'          => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'extra_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], $this->validationMessages());

        $mainImage = $request->file('image')->store('destinations', 'public');

        $extraPaths = [];
        if ($request->hasFile('extra_images')) {
            foreach ($request->file('extra_images') as $file) {
                $extraPaths[] = $file->store('destinations', 'public');
            }
        }

        Destination::create([
            'name'         => $request->name,
            'slug'         => Str::slug($request->name) . '-' . Str::random(4),
            'description'  => $request->description,
            'google_maps'  => $request->google_maps,
            'image'        => $mainImage,
            'extra_images' => $extraPaths,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('destinations.index')->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'google_maps'    => ['nullable', 'string'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'extra_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], $this->validationMessages());

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'google_maps' => $request->google_maps,
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            if ($destination->image && Storage::disk('public')->exists($destination->image)) {
                Storage::disk('public')->delete($destination->image);
            }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        if ($request->hasFile('extra_images')) {
            $currentExtras = $destination->extra_images ?? [];
            foreach ($request->file('extra_images') as $file) {
                $currentExtras[] = $file->store('destinations', 'public');
            }
            $data['extra_images'] = $currentExtras;
        }

        $destination->update($data);
        return redirect()->route('destinations.index')->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->image && Storage::disk('public')->exists($destination->image)) {
            Storage::disk('public')->delete($destination->image);
        }
        if (is_array($destination->extra_images)) {
            foreach ($destination->extra_images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }
        $destination->delete();
        return redirect()->route('destinations.index')->with('success', 'Destinasi berhasil dihapus!');
    }
}