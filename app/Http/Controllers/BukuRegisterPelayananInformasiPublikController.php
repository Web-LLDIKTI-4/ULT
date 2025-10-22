<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exceptions\ImportException;

class BukuRegisterPelayananInformasiPublikController extends Controller
{
    public function index()
    {
        $data = [];

        if (in_array(auth()->user()->roleid, [1])) {
            $data = \App\Models\BukuRegisterPelayananInformasiPublik::with('kategori_informasi')->orderBy('created_at', 'desc')->get();
        } else {
            $data = \App\Models\BukuRegisterPelayananInformasiPublik::with('kategori_informasi')->where('userid', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('buku-register-pelayanan-informasi-publik.index', compact('data'));
    }

    public function create()
    {
        $kategoriInformasi = \App\Models\KategoriInformasi::orderBy('nama_kategori_informasi', 'asc')->get();

        return view('buku-register-pelayanan-informasi-publik.create', compact('kategoriInformasi'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'kategoriinformasiid' => 'required|exists:kategori_informasi,id',
            'nomor_register' => 'required|unique:buku_register_pelayanan_informasi_publik,nomor_register',
            'nama_pemohon' => 'required|max:100',
            'alamat_pemohon' => 'required',
            'kontak_pemohon' => 'required|max:100',
            'informasi_yang_diminta' => 'required',
            'tujuan_permintaan_informasi' => 'required',
            'tanggal_permintaan_informasi' => 'required',
            'tanggal_tanggapan_permohonan' => 'required',
        ], [
            'kategoriinformasiid.required' => 'Kategori informasi harus dipilih.',
            'kategoriinformasiid.exists' => 'Kategori informasi yang dipilih tidak valid.',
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

        return view('buku-register-pelayanan-informasi-publik.show', compact('data'));
    }

    public function edit($id)
    {
        $kategoriInformasi = \App\Models\KategoriInformasi::orderBy('nama_kategori_informasi', 'asc')->get();
        $data = \App\Models\BukuRegisterPelayananInformasiPublik::findOrFail($id);

        return view('buku-register-pelayanan-informasi-publik.edit', compact('data', 'kategoriInformasi'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validatedData = $request->validate([
            'kategoriinformasiid' => 'required|exists:kategori_informasi,id',
            'nomor_register' => 'required',
            'nama_pemohon' => 'required|max:100',
            'alamat_pemohon' => 'required',
            'kontak_pemohon' => 'required|max:100',
            'informasi_yang_diminta' => 'required',
            'tujuan_permintaan_informasi' => 'required',
            'tanggal_permintaan_informasi' => 'required',
            'tanggal_tanggapan_permohonan' => 'required',
        ], [
            'kategoriinformasiid.required' => 'Kategori informasi harus dipilih.',
            'kategoriinformasiid.exists' => 'Kategori informasi yang dipilih tidak valid.',
            'nomor_register.required' => 'Nomor register harus diisi.',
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
            'file' => 'required|mimes:xlsx|max:2048', // allow zip up to 2MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        try {
            $file = $request->file('file');

            Excel::import(new \App\Imports\BukuRegisterImport, $file);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diimpor.'
                ]);
            }

            return redirect()->route('buku-register-pelayanan-informasi-publik.index')
                ->with('success', 'Data berhasil diimpor.');
        } catch (ImportException $e) {
            \Log::error('Import buku register error: '.$e->getMessage(), ['errors' => $e->getErrors()]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->getErrors()
                ], 422);
            }

            return redirect()->back()->withInput()->with('error', $e->getMessage())->with('import_errors', $e->getErrors());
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

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $errorMessages
                ], 422);
            }

            return redirect()->back()->withInput()->withErrors($errorMessages);
        } catch (\Exception $e) {
            \Log::error('Import buku register error: '.$e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal: '.$e->getMessage()
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'Import gagal: '.$e->getMessage());
        }
    }

    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['query']);

            $filename = 'buku_register_pelayanan_informasi_publik_'.date('d-m-Y-His').'.xlsx';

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
