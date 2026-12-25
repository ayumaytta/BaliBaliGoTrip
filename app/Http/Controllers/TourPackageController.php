<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    public function index(Request $request)
    {
        $setting = Setting::first();

        $query = TourPackage::with(['destination'])
            ->where(function ($q) {
                $q->where('is_active', true)->orWhereNull('is_active');
            });

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('custom_destinations', 'like', "%{$search}%");
            });
        }

        if ($type = $request->query('type')) {
            if (in_array($type, ['tour', 'activity'], true)) {
                $query->where(function ($q) use ($type) {
                    if ($type === 'tour') {
                        $q->where('type', 'tour')->orWhereNull('type');
                    } else {
                        $q->where('type', 'activity');
                    }
                });
            }
        }

        $packages = $query->latest()->get();
        $baliTourPackages = $packages->filter(fn ($p) => ($p->type ?? 'tour') !== 'activity')->values();
        $baliActivities = $packages->filter(fn ($p) => ($p->type ?? 'tour') === 'activity')->values();

        return view('packages.index', compact(
            'setting',
            'packages',
            'baliTourPackages',
            'baliActivities'
        ));
    }

    public function show(string $slug)
    {
        $setting = Setting::first();

        $package = TourPackage::with(['destination'])
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        return view('packages.detail', compact('setting', 'package'));
    }
}