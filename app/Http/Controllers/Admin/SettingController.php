<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'  => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:50',
            'whatsapp'   => 'nullable|string|max:50',
            'email'      => 'nullable|email|max:255',
            'address'    => 'nullable|string',
            'instagram'  => 'nullable|string|max:255',
            'facebook'   => 'nullable|string|max:255',
            'tiktok'     => 'nullable|string|max:255',
            'youtube'    => 'nullable|string|max:255',
            'about'      => 'nullable|string',
            'logo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $setting = Setting::first() ?? new Setting();

        $data = [
            'site_name' => $request->filled('site_name') ? $request->site_name : ($setting->site_name ?? 'Bali Bali Go Trip'),
            'phone'     => $request->phone ?? '',
            'whatsapp'  => $request->whatsapp ?? '',
            'email'     => $request->email,
            'address'   => $request->address ?? '',
            'instagram' => $request->instagram,
            'facebook'  => $request->facebook,
            'tiktok'    => $request->tiktok,
            'youtube'   => $request->youtube,
            'about'     => $request->about,
        ];

        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if ($setting->hero_image && Storage::disk('public')->exists($setting->hero_image)) {
                Storage::disk('public')->delete($setting->hero_image);
            }
            $data['hero_image'] = $request->file('hero_image')->store('settings', 'public');
        }

        if ($setting->exists) {
            $setting->update($data);
        } else {
            Setting::create($data);
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan!');
    }
}