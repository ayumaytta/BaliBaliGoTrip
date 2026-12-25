<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $this->mergeItineraryFallbackToStops($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:tour,activity'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'child_price' => ['nullable', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'allow_under_min_pax' => ['nullable', 'boolean'],
            'under_min_pax_surcharge_percent' => ['nullable', 'integer', 'min:0', 'max:300'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string'],
            'itinerary_text' => ['nullable', 'string'],
            'itinerary_items' => ['nullable', 'array'],
            'itinerary_items.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary_items.*.description' => ['nullable', 'string'],
            'schedule_items' => ['nullable', 'array'],
            'schedule_items.*.time' => ['nullable', 'string', 'max:100'],
            'schedule_items.*.activity' => ['nullable', 'string', 'max:1000'],
            'schedule_note' => ['nullable', 'string', 'max:2000'],
            'included' => ['nullable'],
            'included.*' => ['nullable', 'string', 'max:500'],
            'excluded' => ['nullable'],
            'excluded.*' => ['nullable', 'string', 'max:500'],
            'what_to_bring' => ['nullable'],
            'what_to_bring.*' => ['nullable', 'string', 'max:500'],
            'good_to_know' => ['nullable'],
            'good_to_know.*' => ['nullable', 'string', 'max:500'],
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
        $slug = $this->generateUniqueSlug($validated['title']);
        $allowUnderMinPax = $request->boolean('allow_under_min_pax');
        $surchargePercent = $allowUnderMinPax
            ? (int) ($validated['under_min_pax_surcharge_percent'] ?? 50)
            : null;
        $scheduleNote = trim((string) ($validated['schedule_note'] ?? ''));

        TourPackage::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'type' => $type,
            'category' => $type === 'activity' ? 'Bali Activities' : 'Bali Tour Package',
            'badge' => null,
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'child_price' => $validated['child_price'] ?? null,
            'min_pax' => $validated['min_pax'],
            'allow_under_min_pax' => $allowUnderMinPax,
            'under_min_pax_surcharge_percent' => $surchargePercent,
            'image' => $imagePath,
            'extra_images' => $extraImages,
            'destination_stops' => $stops,
            'custom_destinations' => collect($stops)->pluck('name')->filter()->implode(', '),
            'description' => $validated['description'],
            'itinerary_text' => $this->encodeItineraryField($request),
            'schedule_items' => $this->buildScheduleItems($request),
            'schedule_note' => $scheduleNote !== '' ? $scheduleNote : null,
            'included' => $this->encodePointField($request, 'included'),
            'excluded' => $this->encodePointField($request, 'excluded'),
            'what_to_bring' => $this->encodePointField($request, 'what_to_bring'),
            'good_to_know' => $this->encodePointField($request, 'good_to_know'),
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
        $this->mergeItineraryFallbackToStops($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:tour,activity'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'child_price' => ['nullable', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'allow_under_min_pax' => ['nullable', 'boolean'],
            'under_min_pax_surcharge_percent' => ['nullable', 'integer', 'min:0', 'max:300'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'description' => ['required', 'string'],
            'itinerary_text' => ['nullable', 'string'],
            'itinerary_items' => ['nullable', 'array'],
            'itinerary_items.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary_items.*.description' => ['nullable', 'string'],
            'schedule_items' => ['nullable', 'array'],
            'schedule_items.*.time' => ['nullable', 'string', 'max:100'],
            'schedule_items.*.activity' => ['nullable', 'string', 'max:1000'],
            'schedule_note' => ['nullable', 'string', 'max:2000'],
            'included' => ['nullable'],
            'included.*' => ['nullable', 'string', 'max:500'],
            'excluded' => ['nullable'],
            'excluded.*' => ['nullable', 'string', 'max:500'],
            'what_to_bring' => ['nullable'],
            'what_to_bring.*' => ['nullable', 'string', 'max:500'],
            'good_to_know' => ['nullable'],
            'good_to_know.*' => ['nullable', 'string', 'max:500'],
            'terms_payment' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'stops' => ['required', 'array', 'min:1'],
            'stops.*.name' => ['required', 'string', 'max:255'],
            'stops.*.description' => ['nullable', 'string'],
            'stops.*.lat' => ['nullable', 'numeric'],
            'stops.*.lng' => ['nullable', 'numeric'],
            'stops.*.existing_image' => ['nullable', 'string'],
            'stops.*.remove_image' => ['nullable', 'boolean'],
            'stops.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $hasNewMain = $request->hasFile('image');
        $removeMain = $request->boolean('remove_image');
        if (($removeMain || (! $tourPackage->image && ! $hasNewMain)) && ! $hasNewMain) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Foto sampul tidak boleh kosong. Klik Ganti Foto untuk memilih foto baru.']);
        }

        $stopErrors = [];
        foreach ($request->input('stops', []) as $idx => $stop) {
            $removed = filter_var($stop['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $existing = $stop['existing_image'] ?? null;
            $hasNew = $request->hasFile("stops.$idx.image");

            if (($removed || (! $existing && ! $hasNew)) && ! $hasNew) {
                $stopErrors["stops.$idx.image"] = 'Foto destinasi tidak boleh kosong. Klik Ganti Foto untuk memilih foto baru.';
            }
        }
        if (! empty($stopErrors)) {
            return back()->withInput()->withErrors($stopErrors);
        }

        $imagePath = $tourPackage->image;
        if ($hasNewMain) {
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
        $slug = $tourPackage->slug;
        if (! $slug || $tourPackage->title !== $validated['title']) {
            $slug = $this->generateUniqueSlug($validated['title'], $tourPackage->id);
        }

        $allowUnderMinPax = $request->boolean('allow_under_min_pax');
        $surchargePercent = $allowUnderMinPax
            ? (int) ($validated['under_min_pax_surcharge_percent'] ?? 50)
            : null;
        $scheduleNote = trim((string) ($validated['schedule_note'] ?? ''));

        $tourPackage->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'type' => $type,
            'category' => $type === 'activity' ? 'Bali Activities' : 'Bali Tour Package',
            'badge' => null,
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'child_price' => $validated['child_price'] ?? null,
            'min_pax' => $validated['min_pax'],
            'allow_under_min_pax' => $allowUnderMinPax,
            'under_min_pax_surcharge_percent' => $surchargePercent,
            'image' => $imagePath,
            'extra_images' => $extraImages,
            'destination_stops' => $stops,
            'custom_destinations' => collect($stops)->pluck('name')->filter()->implode(', '),
            'description' => $validated['description'],
            'itinerary_text' => $this->encodeItineraryField($request),
            'schedule_items' => $this->buildScheduleItems($request),
            'schedule_note' => $scheduleNote !== '' ? $scheduleNote : null,
            'included' => $this->encodePointField($request, 'included'),
            'excluded' => $this->encodePointField($request, 'excluded'),
            'what_to_bring' => $this->encodePointField($request, 'what_to_bring'),
            'good_to_know' => $this->encodePointField($request, 'good_to_know'),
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

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'paket';
        }

        $slug = $base;
        $counter = 2;

        while (
            TourPackage::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function mergeItineraryFallbackToStops(Request $request): void
    {
        if ($request->has('stops')) {
            return;
        }

        $items = collect($request->input('itinerary_items', []))
            ->map(fn ($row) => trim((string) (is_array($row) ? ($row['title'] ?? '') : '')))
            ->filter()
            ->values();

        if ($items->isNotEmpty()) {
            $request->merge([
                'stops' => $items->map(fn ($title) => [
                    'name' => $title,
                    'lat' => -8.409518,
                    'lng' => 115.188919,
                ])->all(),
            ]);
        }
    }

    private function encodeItineraryField(Request $request): ?string
    {
        if ($request->has('itinerary_items')) {
            $items = collect($request->input('itinerary_items', []))
                ->map(fn ($row) => [
                    'title' => trim((string) (is_array($row) ? ($row['title'] ?? '') : '')),
                    'description' => trim((string) (is_array($row) ? ($row['description'] ?? '') : '')),
                ])
                ->filter(fn ($row) => $row['title'] !== '' || $row['description'] !== '')
                ->values()
                ->all();

            return count($items) > 0 ? json_encode($items, JSON_UNESCAPED_UNICODE) : null;
        }

        $raw = $request->input('itinerary_text');

        return is_string($raw) && trim($raw) !== '' ? $raw : null;
    }

    private function buildScheduleItems(Request $request): ?array
    {
        $items = collect($request->input('schedule_items', []))
            ->map(function ($row) {
                if (! is_array($row)) {
                    return null;
                }

                $time = trim((string) ($row['time'] ?? ''));
                $activity = trim((string) ($row['activity'] ?? ''));

                if ($time === '' && $activity === '') {
                    return null;
                }

                return [
                    'time' => $time,
                    'activity' => $activity,
                ];
            })
            ->filter()
            ->values()
            ->all();

        return count($items) > 0 ? $items : null;
    }

    private function encodePointField(Request $request, string $field): ?string
    {
        $items = TourPackage::parsePointList($request->input($field));

        return count($items) > 0 ? json_encode($items, JSON_UNESCAPED_UNICODE) : null;
    }
}