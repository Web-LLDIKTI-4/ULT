<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BukuRegisterPelayananInformasiPublikController extends Controller
{
    public function index()
    {
        return view('buku-register-pelayanan-informasi-publik.index');
    }

    public function getData()
    {
        if (in_array(auth()->user()->roleid, [1])) {
            $query = \App\Models\BukuRegisterPelayananInformasiPublik::with('kategori_informasi')->orderBy('created_at', 'desc');
        } else {
            $query = \App\Models\BukuRegisterPelayananInformasiPublik::with('kategori_informasi')
                ->where('userid', auth()->id())
                ->orderBy('created_at', 'desc');
        }

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('kategori', function ($data) {
                return $data->kategori_informasi->nama_kategori_informasi ?? '-';
            })
            ->addColumn('action', function ($data) {
                return view('components.button-control-data', [
                    'item' => $data,
                    'prefixRoute' => 'buku-register-pelayanan-informasi-publik',
                    'accessName' => 'manage-buku-register-pelayanan-informasi-publik',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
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
            'nomor_register' => 'required|max:255|unique:buku_register_pelayanan_informasi_publik,nomor_register',
            'nama_pemohon' => 'required|max:255',
            'asal_pemohon' => 'required|max:255',
            'kontak_pemohon' => 'required|max:255',
            'informasi_yang_diminta' => 'required|max:500',
            'tujuan_permintaan_informasi' => 'required|max:500',
            'waktu_permintaan_informasi' => 'required',
            'waktu_dan_tanggapan_permohonan' => 'required',
            'waktu_penyelesaian_permintaan_informasi' => 'nullable',
            'waktu_penerimaan_keberatan' => 'nullable',
            'alasan_pengajuan_keberatan' => 'nullable|max:500',
            'waktu_pemberian_dan_tanggapan_dan_keberatan' => 'nullable',
            'waktu_penyelesaian_keberatan' => 'nullable',
            'komisi_informasi' => 'nullable|max:255',
            'ptun_banding' => 'nullable|max:255',
            'ma_kasasi' => 'nullable|max:255',
            'status_permohonan' => 'required|in:Disetujui,Ditolak',
        ], [
            'kategoriinformasiid.required' => 'Kategori informasi harus dipilih.',
            'kategoriinformasiid.exists' => 'Kategori informasi yang dipilih tidak valid.',
            'nomor_register.required' => 'Nomor register harus diisi.',
            'nomor_register.unique' => 'Nomor register sudah digunakan.',
            'nama_pemohon.required' => 'Nama pemohon harus diisi.',
            'asal_pemohon.required' => 'Asal pemohon harus diisi.',
            'kontak_pemohon.required' => 'Kontak pemohon harus diisi.',
            'informasi_yang_diminta.required' => 'Informasi yang diminta harus diisi.',
            'tujuan_permintaan_informasi.required' => 'Tujuan permintaan informasi harus diisi.',
            'waktu_permintaan_informasi.required' => 'Waktu permintaan informasi harus diisi.',
            'waktu_dan_tanggapan_permohonan.required' => 'Waktu dan tanggapan permohonan harus diisi.',
            'status_permohonan.required' => 'Status permohonan harus dipilih.',
            'status_permohonan.in' => 'Status permohonan tidak valid.',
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
            'nomor_register' => 'required|max:255|unique:buku_register_pelayanan_informasi_publik,nomor_register,'.$id,
            'nama_pemohon' => 'required|max:255',
            'asal_pemohon' => 'required|max:255',
            'kontak_pemohon' => 'required|max:255',
            'informasi_yang_diminta' => 'required|max:500',
            'tujuan_permintaan_informasi' => 'required|max:500',
            'waktu_permintaan_informasi' => 'required',
            'waktu_dan_tanggapan_permohonan' => 'required',
            'waktu_penyelesaian_permintaan_informasi' => 'nullable',
            'waktu_penerimaan_keberatan' => 'nullable',
            'alasan_pengajuan_keberatan' => 'nullable|max:500',
            'waktu_pemberian_dan_tanggapan_dan_keberatan' => 'nullable',
            'waktu_penyelesaian_keberatan' => 'nullable',
            'komisi_informasi' => 'nullable|max:255',
            'ptun_banding' => 'nullable|max:255',
            'ma_kasasi' => 'nullable|max:255',
            'status_permohonan' => 'required|in:Disetujui,Ditolak',
        ], [
            'kategoriinformasiid.required' => 'Kategori informasi harus dipilih.',
            'kategoriinformasiid.exists' => 'Kategori informasi yang dipilih tidak valid.',
            'nomor_register.required' => 'Nomor register harus diisi.',
            'nomor_register.max' => 'Nomor register maksimal 255 karakter.',
            'nomor_register.unique' => 'Nomor register sudah digunakan.',
            'nama_pemohon.required' => 'Nama pemohon harus diisi.',
            'nama_pemohon.max' => 'Nama pemohon maksimal 255 karakter.',
            'asal_pemohon.required' => 'Asal pemohon harus diisi.',
            'asal_pemohon.max' => 'Asal pemohon maksimal 255 karakter.',
            'kontak_pemohon.required' => 'Kontak pemohon harus diisi.',
            'kontak_pemohon.max' => 'Kontak pemohon maksimal 255 karakter.',
            'informasi_yang_diminta.required' => 'Informasi yang diminta harus diisi.',
            'informasi_yang_diminta.max' => 'Informasi yang diminta maksimal 500 karakter.',
            'tujuan_permintaan_informasi.required' => 'Tujuan permintaan informasi harus diisi.',
            'tujuan_permintaan_informasi.max' => 'Tujuan permintaan informasi maksimal 500 karakter.',
            'waktu_permintaan_informasi.required' => 'Waktu permintaan informasi harus diisi.',
            'waktu_dan_tanggapan_permohonan.required' => 'Waktu dan tanggapan permohonan harus diisi.',
            'alasan_pengajuan_keberatan.max' => 'Alasan pengajuan keberatan maksimal 500 karakter.',
            'komisi_informasi.max' => 'Komisi informasi maksimal 255 karakter.',
            'ptun_banding.max' => 'PTUN Banding maksimal 255 karakter.',
            'ma_kasasi.max' => 'MA Kasasi maksimal 255 karakter.',
            'status_permohonan.required' => 'Status permohonan harus dipilih.',
            'status_permohonan.in' => 'Status permohonan tidak valid.',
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
        // Jika request AJAX, return JSON
        $isAjax = $request->ajax() || $request->wantsJson();

        $validator = \Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx|max:2048',
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 2MB.',
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()->all(),
                ], 422);
            }

            return redirect()->back()->withInput()->withErrors($validator);
        }

        try {
            $file = $request->file('file');
            $import = new \App\Imports\BukuRegisterImport(auth()->id());

            \App\Services\XlsxNormalizer::normalize($file);
            Excel::import($import, $file);

            $message = "Data berhasil diimpor. Total: {$import->getImportedCount()} baris.";

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported_count' => $import->getImportedCount(),
                ]);
            }

            return redirect()->route('buku-register-pelayanan-informasi-publik.index')
                ->with('success', $message);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];

            foreach ($failures as $failure) {
                $row = $failure->row();
                $attribute = $failure->attribute();
                foreach ($failure->errors() as $error) {
                    $errorMessages[] = "Baris {$row}, Kolom '{$attribute}': {$error}";
                }
            }

            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi data gagal',
                    'errors' => $errorMessages,
                ], 422);
            }

            return redirect()->back()->withInput()->with('errors', $errorMessages)->with('error', 'Validasi data gagal. Lihat detail error di bawah.');

        } catch (\Exception $e) {
            \Log::error('Import buku register error: '.$e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Parse error message untuk mendapatkan detail baris
            $errorMessage = $e->getMessage();
            $errors = [];

            // Jika error message mengandung multiple baris error
            if (strpos($errorMessage, 'Terjadi kesalahan import:') === 0) {
                $lines = explode("\n", $errorMessage);
                array_shift($lines); // Remove header line
                $errors = array_filter($lines);
            } else {
                $errors = [$errorMessage];
            }

            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal',
                    'errors' => $errors,
                ], 422);
            }

            return redirect()->back()->withInput()->with('errors', $errors)->with('error', 'Import gagal. Lihat detail error di bawah.');
        }
    }

    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['query', 'ids']);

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
