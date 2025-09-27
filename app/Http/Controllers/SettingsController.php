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
        $setting = Settings::first();
        return view('settings.index', compact('setting'));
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
                'app_name' => 'required|max:100',
                'instansi' => 'required|max:100',
            ], [
                'app_name.required' => 'Form tidak boleh kosong!',
                'app_name.max' => 'Maksimal 100 karakter!',
                'instansi.required' => 'Form tidak boleh kosong!',
                'instansi.max' => 'Maksimal 100 karakter!'
            ]);

            $updated = Settings::where('settingsid', $id)->update([
                'app_name' => $request->app_name,
                'instansi' => $request->instansi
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
                'favicon' => 'mimes:jpeg,png,jpg|max:2048',
                'logo' => 'mimes:jpeg,png,jpg|max:2048',
                'background_image' => 'mimes:jpeg,png,jpg|max:2048'
            ], [
                'favicon.mimes' => 'Gambar harus berformat jpeg, png, atau jpg.',
                'favicon.max' => 'Ukuran gambar maksimal 2MB.',
                'logo.mimes' => 'Gambar harus berformat jpeg, png, atau jpg.',
                'logo.max' => 'Ukuran gambar maksimal 2MB.',
                'background_image.mimes' => 'Gambar harus berformat jpeg, png, atau jpg.',
                'background_image.max' => 'Ukuran gambar maksimal 2MB.'
            ]);

            $data = [];
            $setting = Settings::where('settingsid', $id)->first();

            // Jika checkbox default_favicon dicentang, set favicon ke null
            if ($request->has('default_favicon') && $request->default_favicon == 'true') {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->favicon) && file_exists(public_path('images/' . $setting->favicon))) {
                    @unlink(public_path('images/' . $setting->favicon));
                }
                $data['favicon'] = null;
            } else if ($request->hasFile('favicon')) {
                // Proses upload favicon
                if ($setting && !empty($setting->favicon) && file_exists(public_path('images/' . $setting->favicon))) {
                    @unlink(public_path('images/' . $setting->favicon));
                }
                $favicon = $request->file('favicon');
                $faviconName = 'favicon_' . time() . '.' . $favicon->getClientOriginalExtension();
                $favicon->move(public_path('images'), $faviconName);
                $data['favicon'] = $faviconName;
            }

            // Jika checkbox default_logo dicentang, set logo ke null
            if ($request->has('default_logo') && $request->default_logo == 'true') {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->logo) && file_exists(public_path('images/' . $setting->logo))) {
                    @unlink(public_path('images/' . $setting->logo));
                }
                $data['logo'] = null;
            } else if ($request->hasFile('logo')) {
                // Proses upload logo
                if ($setting && !empty($setting->logo) && file_exists(public_path('images/' . $setting->logo))) {
                    @unlink(public_path('images/' . $setting->logo));
                }
                $logo = $request->file('logo');
                $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
                $logo->move(public_path('images'), $logoName);
                $data['logo'] = $logoName;
            }

            // Jika checkbox default_background dicentang, set background_image ke null
            if ($request->has('default_background') && $request->default_background == 'true') {
                // Hapus file lama jika ada
                if ($setting && !empty($setting->background_image) && file_exists(public_path('images/' . $setting->background_image))) {
                    @unlink(public_path('images/' . $setting->background_image));
                }
                $data['background_image'] = null;
            } else if ($request->hasFile('background_image')) {
                // Proses upload background_image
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

        if ($request->form_type === "sosmed") {
            $updated = Settings::where('settingsid', $id)->update([
                'link_tiktok' => $request->link_tiktok,
                'link_x' => $request->link_x,
                'link_instagram' => $request->link_instagram,
                'link_facebook' => $request->link_facebook,
                'link_youtube' => $request->link_youtube
            ]);
            return back()->with('success', 'Nama aplikasi berhasil diperbarui.');
        }

        if ($request->form_type === "tools") {
            $request->validate([
                'cap_stempel' => 'mimes:png,jpg,jpeg|max:2048', // Batasi hanya format gambar dan ukuran maksimal 2MB
            ], [
                'cap_stempel.mimes' => 'Gambar harus berformat png, jpg, atau jpeg.',
                'cap_stempel.max' => 'Ukuran gambar maksimal 2MB.'
            ]);

            $data = [];
            $setting = Settings::where('settingsid', $id)->first();

            if ($request->hasFile('cap_stempel')) {
                // Proses upload cap_stempel
                if ($setting && !empty($setting->cap_stempel) && file_exists(public_path('images/' . $setting->cap_stempel))) {
                    @unlink(public_path('images/' . $setting->cap_stempel));
                }
                $capStempel = $request->file('cap_stempel');
                $capStempelName = 'cap_stempel_' . time() . '.' . $capStempel->getClientOriginalExtension();
                $capStempel->move(public_path('images'), $capStempelName);
                $data['cap_stempel'] = $capStempelName;
            }

            if (count($data) > 0) {
                $updated = Settings::where('settingsid', $id)->update($data);

                if ($updated) {
                    return back()->with('success', 'Pengaturan berhasil diperbarui.');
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
