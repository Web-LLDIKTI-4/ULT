<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Penanganan update nama aplikasi dan instansi
        if ($request->form_type === 'app_name') {
            $request->validate([
                'app_name' => 'required|max:100',
                'app_name_singkatan' => 'required|max:50',
                'instansi' => 'required|max:100',
                'instansi_singkatan' => 'required|max:50',
            ], [
                'app_name.required' => 'Nama Aplikasi tidak boleh kosong!',
                'app_name.max' => 'Maksimal 100 karakter!',
                'app_name_singkatan.required' => 'Nama Aplikasi Singkatan tidak boleh kosong!',
                'app_name_singkatan.max' => 'Maksimal 50 karakter!',
                'instansi.required' => 'Nama Instansi tidak boleh kosong!',
                'instansi.max' => 'Maksimal 100 karakter!',
                'instansi_singkatan.required' => 'Nama Instansi Singkatan tidak boleh kosong!',
                'instansi_singkatan.max' => 'Maksimal 50 karakter!',
            ]);

            $updated = Settings::where('settingsid', $id)->update([
                'app_name' => $request->app_name,
                'app_name_singkatan' => $request->app_name_singkatan,
                'instansi' => $request->instansi,
                'instansi_singkatan' => $request->instansi_singkatan,
            ]);

            if ($updated) {
                // Log Pengguna
                \App\Models\LogPengguna::create([
                    'userid' => Auth::id(),
                    'aktivitas' => 'Memperbarui Nama Aplikasi dan Instansi',
                    'ip_address' => $request->ip(),
                    'lokasi' => get_location_from_ip($request->ip()),
                    'user_agent' => $request->userAgent(),
                    'keterangan' => 'Memperbarui Nama Aplikasi dan Instansi menjadi: '.$request->app_name.' / '.$request->instansi,
                ]);

                return back()->with('success', 'Nama aplikasi berhasil diperbarui.');
            } else {
                // Log Pengguna
                \App\Models\LogPengguna::create([
                    'userid' => Auth::id(),
                    'aktivitas' => 'Gagal Memperbarui Pengaturan Nama Aplikasi dan Instansi!',
                    'ip_address' => $request->ip(),
                    'lokasi' => get_location_from_ip($request->ip()),
                    'user_agent' => $request->userAgent(),
                    'keterangan' => 'Gagal Memperbarui Pengaturan Nama Aplikasi dan Instansi, Karena Pengaturan Tidak Ditemukan.',
                ]);

                return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
            }
        }

        // Penanganan update logo, background, dan warna tema
        if ($request->form_type === 'appearance') {
            $request->validate([
                'color' => 'required',
            ], [
                'color.required' => 'Warna tema harus dipilih!',
            ]);

            $data = [
                'theme_color' => $request->color === 'custom' ? $request->custom_color : $request->color,
            ];

            $updated = Settings::where('settingsid', $id)->update($data);

            if ($updated) {
                // Log Pengguna
                \App\Models\LogPengguna::create([
                    'userid' => Auth::id(),
                    'aktivitas' => 'Memperbarui Pengaturan Tampilan',
                    'ip_address' => $request->ip(),
                    'lokasi' => get_location_from_ip($request->ip()),
                    'user_agent' => $request->userAgent(),
                    'keterangan' => 'Memperbarui Pengaturan Tampilan dengan warna tema: '.$data['theme_color'],
                ]);

                return back()->with('success', 'Pengaturan tampilan berhasil diperbarui.');
            } else {
                // Log Pengguna
                \App\Models\LogPengguna::create([
                    'userid' => Auth::id(),
                    'aktivitas' => 'Gagal Memperbarui Pengaturan Warna Tema!',
                    'ip_address' => $request->ip(),
                    'lokasi' => get_location_from_ip($request->ip()),
                    'user_agent' => $request->userAgent(),
                    'keterangan' => 'Gagal Memperbarui Pengaturan Warna Tema, Karena Pengaturan Tidak Ditemukan.',
                ]);

                return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
            }
        }

        if ($request->form_type === 'image') {
            $request->validate([
                'favicon' => 'mimes:jpeg,png,jpg,ico|max:2048',
                'logo' => 'mimes:jpeg,png,jpg|max:2048',
                'background_image' => 'mimes:jpeg,png,jpg|max:2048',
            ], [
                'favicon.mimes' => 'Gambar harus berformat jpeg, png, jpg, atau ico.',
                'favicon.max' => 'Ukuran gambar maksimal 2MB.',
                'logo.mimes' => 'Gambar harus berformat jpeg, png, jpg.',
                'logo.max' => 'Ukuran gambar maksimal 2MB.',
                'background_image.mimes' => 'Gambar harus berformat jpeg, png, jpg.',
                'background_image.max' => 'Ukuran gambar maksimal 2MB.',
            ]);

            $data = [];
            $setting = Settings::where('settingsid', $id)->first();

            // Jika checkbox default_favicon dicentang, set favicon ke null
            if ($request->has('default_favicon') && $request->default_favicon == 'true') {
                // Hapus file lama jika ada
                if ($setting && ! empty($setting->favicon) && file_exists(public_path('images/'.$setting->favicon))) {
                    @unlink(public_path('images/'.$setting->favicon));
                }
                $data['favicon'] = null;
            } elseif ($request->hasFile('favicon')) {
                // Proses upload favicon
                if ($setting && ! empty($setting->favicon) && file_exists(public_path('images/'.$setting->favicon))) {
                    @unlink(public_path('images/'.$setting->favicon));
                }
                $favicon = $request->file('favicon');
                $faviconName = 'favicon_'.time().'.'.$favicon->getClientOriginalExtension();
                $favicon->move(public_path('images'), $faviconName);
                $data['favicon'] = $faviconName;
            }

            // Jika checkbox default_logo dicentang, set logo ke null
            if ($request->has('default_logo') && $request->default_logo == 'true') {
                // Hapus file lama jika ada
                if ($setting && ! empty($setting->logo) && file_exists(public_path('images/'.$setting->logo))) {
                    @unlink(public_path('images/'.$setting->logo));
                }
                $data['logo'] = null;
            } elseif ($request->hasFile('logo')) {
                // Proses upload logo
                if ($setting && ! empty($setting->logo) && file_exists(public_path('images/'.$setting->logo))) {
                    @unlink(public_path('images/'.$setting->logo));
                }
                $logo = $request->file('logo');
                $logoName = 'logo_'.time().'.'.$logo->getClientOriginalExtension();
                $logo->move(public_path('images'), $logoName);
                $data['logo'] = $logoName;
            }

            // Jika checkbox default_background dicentang, set background_image ke null
            if ($request->has('default_background') && $request->default_background == 'true') {
                // Hapus file lama jika ada
                if ($setting && ! empty($setting->background_image) && file_exists(public_path('images/'.$setting->background_image))) {
                    @unlink(public_path('images/'.$setting->background_image));
                }
                $data['background_image'] = null;
            } elseif ($request->hasFile('background_image')) {
                // Proses upload background_image
                if ($setting && ! empty($setting->background_image) && file_exists(public_path('images/'.$setting->background_image))) {
                    @unlink(public_path('images/'.$setting->background_image));
                }
                $bgImage = $request->file('background_image');
                $bgImageName = 'background_'.time().'.'.$bgImage->getClientOriginalExtension();
                $bgImage->move(public_path('images'), $bgImageName);
                $data['background_image'] = $bgImageName;
            }

            if (count($data) > 0) {
                $updated = Settings::where('settingsid', $id)->update($data);

                if ($updated) {
                    // Log Pengguna
                    \App\Models\LogPengguna::create([
                        'userid' => Auth::id(),
                        'aktivitas' => 'Berhasil Memperbarui Pengaturan Tampilan Gambar!',
                        'ip_address' => $request->ip(),
                        'lokasi' => get_location_from_ip($request->ip()),
                        'user_agent' => $request->userAgent(),
                        'keterangan' => 'Berhasil Memperbarui Pengaturan Tampilan Gambar.',
                    ]);

                    return back()->with('success', 'Pengaturan gambar berhasil diperbarui.');
                } else {
                    // Log Pengguna
                    \App\Models\LogPengguna::create([
                        'userid' => Auth::id(),
                        'aktivitas' => 'Gagal Memperbarui Pengaturan Tampilan Gambar!',
                        'ip_address' => $request->ip(),
                        'lokasi' => get_location_from_ip($request->ip()),
                        'user_agent' => $request->userAgent(),
                        'keterangan' => 'Gagal Memperbarui Pengaturan Tampilan Gambar, Karena Pengaturan Tidak Ditemukan.',
                    ]);

                    return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
                }
            }
        }

        if ($request->form_type === 'sosmed') {
            // Ambil data lama untuk membandingkan perubahan
            $setting = Settings::where('settingsid', $id)->first();

            $updated = Settings::where('settingsid', $id)->update([
                'link_tiktok' => $request->link_tiktok,
                'link_x' => $request->link_x,
                'link_instagram' => $request->link_instagram,
                'link_facebook' => $request->link_facebook,
                'link_youtube' => $request->link_youtube,
            ]);

            // Cek field mana saja yang berubah
            $changedFields = [];

            if ($setting->link_tiktok !== $request->link_tiktok) {
                $changedFields[] = 'TikTok: '.($request->link_tiktok ?: '(dihapus)');
            }
            if ($setting->link_x !== $request->link_x) {
                $changedFields[] = 'X (Twitter): '.($request->link_x ?: '(dihapus)');
            }
            if ($setting->link_instagram !== $request->link_instagram) {
                $changedFields[] = 'Instagram: '.($request->link_instagram ?: '(dihapus)');
            }
            if ($setting->link_facebook !== $request->link_facebook) {
                $changedFields[] = 'Facebook: '.($request->link_facebook ?: '(dihapus)');
            }
            if ($setting->link_youtube !== $request->link_youtube) {
                $changedFields[] = 'YouTube: '.($request->link_youtube ?: '(dihapus)');
            }

            // Buat keterangan detail
            $keterangan = count($changedFields) > 0
                ? 'Memperbarui link sosial media: '.implode(', ', $changedFields)
                : 'Tidak ada perubahan pada pengaturan sosial media.';

            \App\Models\LogPengguna::create([
                'userid' => Auth::id(),
                'aktivitas' => 'Berhasil Memperbarui Pengaturan Sosial Media!',
                'ip_address' => $request->ip(),
                'lokasi' => get_location_from_ip($request->ip()),
                'user_agent' => $request->userAgent(),
                'keterangan' => $keterangan,
            ]);

            return back()->with('success', 'Nama aplikasi berhasil diperbarui.');
        }

        if ($request->form_type === 'tools') {
            $request->validate([
                'cap_stempel' => 'mimes:png,jpg,jpeg|max:2048', // Batasi hanya format gambar dan ukuran maksimal 2MB
            ], [
                'cap_stempel.mimes' => 'Gambar harus berformat png, jpg, atau jpeg.',
                'cap_stempel.max' => 'Ukuran gambar maksimal 2MB.',
            ]);

            $data = [];
            $setting = Settings::where('settingsid', $id)->first();

            if ($request->hasFile('cap_stempel')) {
                // Proses upload cap_stempel
                if ($setting && ! empty($setting->cap_stempel) && file_exists(public_path('images/'.$setting->cap_stempel))) {
                    @unlink(public_path('images/'.$setting->cap_stempel));
                }
                $capStempel = $request->file('cap_stempel');
                $capStempelName = 'cap_stempel_'.time().'.'.$capStempel->getClientOriginalExtension();
                $capStempel->move(public_path('images'), $capStempelName);
                $data['cap_stempel'] = $capStempelName;
            }

            if (count($data) > 0) {
                $updated = Settings::where('settingsid', $id)->update($data);

                if ($updated) {
                    // Log Pengguna
                    \App\Models\LogPengguna::create([
                        'userid' => Auth::id(),
                        'aktivitas' => 'Memperbarui Pengaturan Tampilan Stempel',
                        'ip_address' => $request->ip(),
                        'lokasi' => get_location_from_ip($request->ip()),
                        'user_agent' => $request->userAgent(),
                        'keterangan' => 'Memperbarui Pengaturan Tampilan Stempel.',
                    ]);

                    return back()->with('success', 'Pengaturan berhasil diperbarui.');
                } else {
                    // Log Pengguna
                    \App\Models\LogPengguna::create([
                        'userid' => Auth::id(),
                        'aktivitas' => 'Gagal Memperbarui Pengaturan Tampilan Stempel!',
                        'ip_address' => $request->ip(),
                        'lokasi' => get_location_from_ip($request->ip()),
                        'user_agent' => $request->userAgent(),
                        'keterangan' => 'Gagal Memperbarui Pengaturan Tampilan Stempel, Karena Pengaturan Tidak Ditemukan.',
                    ]);

                    return back()->with('error', 'Pengaturan tidak ditemukan atau gagal diperbarui.');
                }
            }
        }

        return back()->with('error', 'Kesalahan saat memperbarui pengaturan. Silakan coba lagi.');
    }
}
