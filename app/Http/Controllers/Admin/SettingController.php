<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first();
        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'village_name' => ['required', 'string'],
            'village_address' => ['required', 'string'],
            'village_phone' => ['required', 'string'],
            'village_email' => ['required', 'email'],
            'village_website' => ['nullable', 'string'],
            'subdistrict_name' => ['required', 'string'],
            'regency_name' => ['required', 'string'],
            'province_name' => ['required', 'string'],
            'official_name' => ['required', 'string'],
            'official_position' => ['required', 'string'],
            'official_phone' => ['required', 'string'],
            'official_email' => ['required', 'email'],
            'official_nipd' => ['required', 'string'],
            'village_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        if ($request->hasFile('village_logo')) {
            $logo = $request->file('village_logo')->store('settings', 'public');
            if ($logo === false) {
                throw new \RuntimeException('Logo desa gagal disimpan.');
            }
            $data['village_logo'] = $logo;
        } else {
            unset($data['village_logo']);
        }

        $data['village_website'] = $data['village_website'] ?? '';

        $setting = Setting::first();
        if ($setting) {
            $oldLogo = $setting->village_logo;
            $setting->update($data);

            if (
                $request->hasFile('village_logo')
                && $oldLogo !== ''
                && $oldLogo !== $data['village_logo']
            ) {
                Storage::disk('public')->delete($oldLogo);
            }
        } else {
            Setting::create([
                'village_logo' => '',
                ...$data,
            ]);
        }

        return back()->with('success', 'Pengaturan desa berhasil diperbarui.');
    }
}
