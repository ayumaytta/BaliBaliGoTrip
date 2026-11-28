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
            'site_name'   => 'required|string|max:255',
            'phone'       => 'required|string|max:50',
            'whatsapp'    => 'required|string|max:50',
            'email'       => 'nullable|email|max:255',
            'address'     => 'required|string',
            'instagram'   => 'nullable|string|max:255',
            'facebook'    => 'nullable|string|max:255',
            'youtube'     => 'nullable|string|max:255',
            'google_maps' => 'nullable|string',
            'about'       => 'nullable|string',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $setting = Setting::first() ?? new Setting();

        $data = $request->only([
            'site_name', 'phone', 'whatsapp', 'email', 'address',
            'instagram', 'facebook', 'youtube', 'google_maps', 'about'
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($setting->exists) {
            $setting->update($data);
        } else {
            Setting::create($data);
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan!');
    }
}