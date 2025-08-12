<?php

namespace App\Http\Controllers;

use App\Models\Settings;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.settings.index', [
            'setting' => \App\Models\Settings::first()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if ($request->form_type === "app_name") {
            $request->validate([
                'app_name' => 'required|max:100'
            ], [
                'app_name.required' => 'Form tidak boleh kosong!',
                'app_name.max' => 'Maksimal 100 karakter!'
            ]);

            $updated = Settings::where('settingsid', $id)->update([
                'app_name' => $request->app_name
            ]);

            if ($updated) {
                return back()->with('success', 'Nama aplikasi berhasil diperbarui.');
            } else {
                return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
            }
        }

        // Penanganan update logo, background, dan warna tema
        if ($request->form_type === "appearance") {
            $request->validate([
                'color' => 'required',
            ], [
                'color.required' => 'Warna tema harus dipilih!'
            ]);

            $data = [
                'theme_color' => $request->color === 'custom' ? $request->custom_color : $request->color
            ];

            $updated = Settings::where('settingsid', $id)->update($data);

            if ($updated) {
                return back()->with('success', 'Pengaturan tampilan berhasil diperbarui.');
            } else {
                return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
            }
        }

        if ($request->form_type === "image") {
            $request->validate([
                'logo_small' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'logo_large' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = [];
            $setting = Settings::where('settingsid', $id)->first();

            // Proses upload logo_small
            if ($request->hasFile('logo_small')) {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->logo_small) && file_exists(public_path('images/' . $setting->logo_small))) {
                    @unlink(public_path('images/' . $setting->logo_small));
                }
                $logoSmall = $request->file('logo_small');
                $logoSmallName = 'logo_small_' . time() . '.' . $logoSmall->getClientOriginalExtension();
                $logoSmall->move(public_path('images'), $logoSmallName);
                $data['logo_small'] = $logoSmallName;
            }

            // Proses upload logo_large
            if ($request->hasFile('logo_large')) {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->logo_large) && file_exists(public_path('images/' . $setting->logo_large))) {
                    @unlink(public_path('images/' . $setting->logo_large));
                }
                $logoLarge = $request->file('logo_large');
                $logoLargeName = 'logo_large_' . time() . '.' . $logoLarge->getClientOriginalExtension();
                $logoLarge->move(public_path('images'), $logoLargeName);
                $data['logo_large'] = $logoLargeName;
            }

            // Proses upload background_image
            if ($request->hasFile('background_image')) {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->background_image) && file_exists(public_path('images/' . $setting->background_image))) {
                    @unlink(public_path('images/' . $setting->background_image));
                }
                $bgImage = $request->file('background_image');
                $bgImageName = 'background_' . time() . '.' . $bgImage->getClientOriginalExtension();
                $bgImage->move(public_path('images'), $bgImageName);
                $data['background_image'] = $bgImageName;
            }

            if (count($data) > 0) {
                $updated = Settings::where('settingsid', $id)->update($data);

                if ($updated) {
                    return back()->with('success', 'Pengaturan gambar berhasil diperbarui.');
                } else {
                    return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
                }
            }
        }

        return back()->with('error', 'Kesalahan saat memperbarui pengaturan. Silakan coba lagi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
