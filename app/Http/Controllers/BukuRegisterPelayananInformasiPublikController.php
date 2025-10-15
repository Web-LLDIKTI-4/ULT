<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BukuRegisterPelayananInformasiPublikController extends Controller
{
    public function index()
    {
        $data = [];

        if (in_array(auth()->user()->roleid, [1])) {
            $data = \App\Models\BukuRegisterPelayananInformasiPublik::orderBy('created_at', 'desc')->get();
        } else {
            $data = \App\Models\BukuRegisterPelayananInformasiPublik::where('userid', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('buku-register-pelayanan-informasi-publik.index', compact('data'));
    }

    public function create()
    {
        return view('buku-register-pelayanan-informasi-publik.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'nomor_register' => 'required|unique:buku_register_pelayanan_informasi_publik,nomor_register',
            'nama_pemohon' => 'required|max:100',
            'alamat_pemohon' => 'required',
            'kontak_pemohon' => 'required|max:100',
            'informasi_yang_diminta' => 'required',
            'tujuan_permintaan_informasi' => 'required',
            'tanggal_permintaan_informasi' => 'required',
            'tanggal_tanggapan_permohonan' => 'required',
        ], [
            'nomor_register.required' => 'Nomor register harus diisi.',
            'nomor_register.unique' => 'Nomor register sudah digunakan.',
            'nama_pemohon.required' => 'Nama pemohon harus diisi.',
            'alamat_pemohon.required' => 'Alamat pemohon harus diisi.',
            'kontak_pemohon.required' => 'Kontak pemohon harus diisi.',
            'informasi_yang_diminta.required' => 'Informasi yang diminta harus diisi.',
            'tujuan_permintaan_informasi.required' => 'Tujuan permintaan informasi harus diisi.',
            'tanggal_permintaan_informasi.required' => 'Tanggal permintaan informasi harus diisi.',
            'tanggal_tanggapan_permohonan.required' => 'Tanggal tanggapan permohonan harus diisi.',
        ]);

        // Simpan data ke database
        \App\Models\BukuRegisterPelayananInformasiPublik::create(['userid' => auth()->id()] + $validatedData);

        return redirect()->route('buku-register-pelayanan-informasi-publik.index')
            ->with('success', 'Data berhasil disimpan.');
    }

    public function show($id)
    {
        $data = \App\Models\BukuRegisterPelayananInformasiPublik::findOrFail($id);

        return view('buku-register-pelayanan-informasi-publik.detail', compact('data'));
    }

    public function edit($id)
    {
        $data = \App\Models\BukuRegisterPelayananInformasiPublik::findOrFail($id);

        return view('buku-register-pelayanan-informasi-publik.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validatedData = $request->validate([
            'nomor_register' => 'required|unique:buku_register_pelayanan_informasi_publik,nomor_register,'.$id,
            'nama_pemohon' => 'required|max:100',
            'alamat_pemohon' => 'required',
            'kontak_pemohon' => 'required|max:100',
            'informasi_yang_diminta' => 'required',
            'tujuan_permintaan_informasi' => 'required',
            'tanggal_permintaan_informasi' => 'required',
            'tanggal_tanggapan_permohonan' => 'required',
        ], [
            'nomor_register.required' => 'Nomor register harus diisi.',
            'nomor_register.unique' => 'Nomor register sudah digunakan.',
            'nama_pemohon.required' => 'Nama pemohon harus diisi.',
            'alamat_pemohon.required' => 'Alamat pemohon harus diisi.',
            'kontak_pemohon.required' => 'Kontak pemohon harus diisi.',
            'informasi_yang_diminta.required' => 'Informasi yang diminta harus diisi.',
            'tujuan_permintaan_informasi.required' => 'Tujuan permintaan informasi harus diisi.',
            'tanggal_permintaan_informasi.required' => 'Tanggal permintaan informasi harus diisi.',
            'tanggal_tanggapan_permohonan.required' => 'Tanggal tanggapan permohonan harus diisi.',
        ]);

        // Update data di database
        $data = \App\Models\BukuRegisterPelayananInformasiPublik::findOrFail($id);
        $data->update($validatedData);

        return redirect()->route('buku-register-pelayanan-informasi-publik.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = \App\Models\BukuRegisterPelayananInformasiPublik::findOrFail($id);
        $data->delete();

        return redirect()->route('buku-register-pelayanan-informasi-publik.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048', // allow zip up to 2MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx/xls/csv).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        try {
            $file = $request->file('file');

            Excel::import(new \App\Imports\BukuRegisterImport, $file);

            return redirect()->route('buku-register-pelayanan-informasi-publik.index')
                ->with('success', 'Data berhasil diimpor.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];

            foreach ($failures as $failure) {
                $row = $failure->row(); // row yang gagal
                $attribute = $failure->attribute(); // kolom yang gagal
                foreach ($failure->errors() as $error) {
                    $errorMessages[] = "Baris {$row}, Kolom '{$attribute}': {$error}";
                }
            }

            return redirect()->back()->withInput()->withErrors($errorMessages);
        } catch (\Exception $e) {
            \Log::error('Import buku register error: '.$e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Import gagal: '.$e->getMessage());
        }
    }

    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['query']);

            $filename = 'buku_register_pelayanan_informasi_publik_' . date('d-m-Y-His') . '.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\BukuRegisterExport(auth()->user(), $filters),
                $filename
            );

        } catch (\Exception $e) {
            // \Log::error('Export buku register error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Export gagal: '.$e->getMessage());
        }
    }
}
