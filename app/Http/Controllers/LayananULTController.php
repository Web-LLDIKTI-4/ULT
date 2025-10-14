<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // added for ZIP import
use ZipArchive;

class LayananULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::all();

        if (in_array(auth()->user()->roles->id, [1, 5, 7])) {
            $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian']);
        } else {
            $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian'])
                ->where('userid', auth()->user()->id);
        }

        $layananULT = $layananULT->orderByDesc('created_at')->get();

        return view('layanan-ult.index', compact('layananULT', 'jenis_layanan'));
    }

    public function showQRCode($id)
    {
        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);

        return view('layanan-ult.qrcode-tampil-tanda-terima', compact('layananULT'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $jenis_layanan = \App\Models\JenisLayanan::orderBy('nama_layanan')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();
        $setting = \App\Models\Settings::first();

        return view('layanan-ult.create', compact('status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_tamu', 'klasifikasi_layanan', 'tim_kerja', 'setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenislayananid' => 'required',
            'kategoritamuid' => 'required',
            'klasifikasi_layanan' => 'required|min:1',
            'klasifikasi_layanan.*' => 'exists:klasifikasi_layanan,id',
            'tim_kerja' => 'required',
            'tim_kerja.*' => 'exists:tim_kerja,id',
            'tanggal' => 'required',
            'nama' => 'required|max:100',
            'asal' => 'required|max:100',
            'deskripsi_layanan' => 'required',

            'statustindaklanjutid' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required_if:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'file_penyelesaian_list.*' => 'required_if:statuspengaduanid,2|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'signature-menyerahkan' => 'required_if:dokumen,YA',
            'signature-penerima' => 'required_if:dokumen,YA',
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            'klasifikasi_layanan.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasi_layanan.*.exists' => 'Klasifikasi layanan tidak valid.',
            'tim_kerja.required' => 'Tim kerja harus dipilih.',
            'tim_kerja.*.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama tamu harus diisi.',
            'nama.max' => 'Nama tamu tidak boleh lebih dari 100 karakter.',
            'asal.required' => 'Asal tamu harus diisi.',
            'asal.max' => 'Asal tamu tidak boleh lebih dari 100 karakter.',
            'deskripsi_layanan.required' => 'Deskripsi layanan harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian harus diisi saat status pengaduan selesai.',

            'file_penyelesaian_list.*.required_if' => 'File penyelesaian harus diunggah saat status pengaduan selesai.',
            'file_penyelesaian_list.*.mimes' => 'File penyelesaian harus berformat: jpg, jpeg, png, pdf, doc, docx.',
            'file_penyelesaian_list.*.max' => 'Ukuran file penyelesaian maksimal 5MB.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'nama_berkas.max' => 'Nama berkas maksimal 100 karakter.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'signature-menyerahkan.required_if' => 'Tanda tangan yang menyerahkan wajib diisi ketika mengajukan berkas.',
            'signature-penerima.required_if' => 'Tanda tangan penerima wajib diisi ketika mengajukan berkas.',
        ]);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        // Create main layanan record
        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'jenislayananid' => $request->jenislayananid,
            'kategoritamuid' => $request->kategoritamuid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'asal' => $request->asal,
            'deskripsi_layanan' => $isPengaduan ? null : ($request->deskripsi_layanan ?? null),

            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,

            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string) $statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,

            'dokumen' => $dokumenFlag,
            'nama_berkas' => $dokumenFlag === 'YA' ? $request->nama_berkas : null,
            'jumlah_berkas' => $dokumenFlag === 'YA' ? $request->jumlah_berkas : null,
            'kelengkapan' => $dokumenFlag === 'YA' ? $request->kelengkapan : null,
            'kekurangan' => ($dokumenFlag === 'YA' && $request->kelengkapan === 'Tidak Lengkap') ? $request->kekurangan : null,
            'signature_menyerahkan' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-menyerahkan') ? $request->input('signature-menyerahkan') : $layananULT->signature_menyerahkan) : null,
            'signature_penerima' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-penerima') ? $request->input('signature-penerima') : $layananULT->signature_penerima) : null,
        ]);

        // Attach klasifikasi layanan (many-to-many)
        if ($request->has('klasifikasi_layanan') && is_array($request->klasifikasi_layanan)) {
            $layananULT->klasifikasi_layanan()->attach($request->klasifikasi_layanan);
        }

        // Attach tim kerja (many-to-many)
        if ($request->has('tim_kerja') && is_array($request->tim_kerja)) {
            $layananULT->tim_kerja()->attach($request->tim_kerja);
        }

        // Handle file uploads for penyelesaian
        if ($request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                    $filePath = $file->storeAs('dokumen-penyelesaian-pengaduan', $fileName, 'public');

                    \App\Models\LayananUltFilePenyelesaian::create([
                        'layananultid' => $layananULT->id,
                        'nama_file' => $originalName, // Nama file asli untuk tampilan
                        'path_file' => $filePath, // Path file yang sebenarnya di storage
                        'ukuran_file' => $file->getSize(),
                        'tipe_file' => $file->getClientMimeType(),
                    ]);
                }
            }
        }

        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'created',
            'description' => 'telah ditambahkan oleh '.auth()->user()->name.'.',
        ]);

        if ($dokumenFlag === 'YA') {
            \App\Models\TandaTerima::create([
                'layananultid' => $layananULT->id,
                'nama_berkas' => $request->nama_berkas,
                'jumlah_berkas' => $request->jumlah_berkas,
                'kelengkapan' => $request->kelengkapan,
                'kekurangan' => $request->kekurangan,
            ]);
        }

        $klasifikasiNames = $layananULT->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
        $title = null;
        $message = null;

        if ($layananULT->statuspengaduanid == '1') {
            $title = 'Pengaduan Telah Dibuka';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($layananULT->statuspengaduanid == '2') {
            $title = 'Pengaduan Telah Ditutup';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($title && $message) {
            \App\Events\NewNotification::dispatch(
                1, // user dengan role 1 SUPERADMIN
                '/ult/'.$layananULT->id.'/show',
                $title,
                $message
            );
        }

        return redirect()->route('ult.index')->with('success', 'Layanan ULT berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja', 'jenis_layanan', 'kategori_tamu', 'file_penyelesaian', 'file_penyelesaian_list', 'tanda_terima'])->findOrFail($id);
        $logs = \App\Models\LogLayananULT::where('layananultid', $layananULT->id)
            ->orderByDesc('created_at')
            ->get();

        return view('layanan-ult.detail', compact('layananULT', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja', 'file_penyelesaian', 'file_penyelesaian_list'])->findOrFail($id);
        $status_pengaduan = \App\Models\StatusPengaduan::orderBy('nama_status_pengaduan')->get();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::orderBy('nama_status_tindaklanjut')->get();
        $jenis_layanan = \App\Models\JenisLayanan::orderBy('nama_layanan')->get();
        $kategori_tamu = \App\Models\KategoriTamu::orderBy('nama_kategori')->get();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::orderBy('nama_klasifikasi')->get();
        $tim_kerja = \App\Models\TimKerja::orderBy('nama_tim')->get();

        return view('layanan-ult.edit', compact('layananULT', 'status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_tamu', 'klasifikasi_layanan', 'tim_kerja', 'setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenislayananid' => 'required',
            'kategoritamuid' => 'required',
            'klasifikasi_layanan' => 'required|min:1',
            'klasifikasi_layanan.*' => 'exists:klasifikasi_layanan,id',
            'tim_kerja' => 'required',
            'tim_kerja.*' => 'exists:tim_kerja,id',
            'tanggal' => 'required',
            'nama' => 'required|max:100',
            'asal' => 'required|max:100',
            'deskripsi_layanan' => 'required',

            'statustindaklanjutid' => 'required',
            'deskripsi_tindaklanjut' => 'required',

            'statuspengaduanid' => 'required_if:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'file_penyelesaian_list.*' => 'required_if:statuspengaduanid,2|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'signature-menyerahkan' => 'required_if:dokumen,YA',
            'signature-penerima' => 'required_if:dokumen,YA',
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoritamuid.required' => 'Kategori tamu harus dipilih.',
            'klasifikasi_layanan.required' => 'Klasifikasi layanan harus dipilih.',
            'klasifikasi_layanan.*.exists' => 'Klasifikasi layanan tidak valid.',
            'tim_kerja.required' => 'Tim kerja harus dipilih.',
            'tim_kerja.*.exists' => 'Tim kerja tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama tamu harus diisi.',
            'nama.max' => 'Nama tamu tidak boleh lebih dari 100 karakter.',
            'asal.required' => 'Asal tamu harus diisi.',
            'asal.max' => 'Asal tamu tidak boleh lebih dari 100 karakter.',
            'deskripsi_layanan.required' => 'Deskripsi layanan harus diisi.',

            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian harus diisi saat status pengaduan selesai.',

            'file_penyelesaian_list.*.required_if' => 'File penyelesaian harus diunggah saat status pengaduan selesai.',
            'file_penyelesaian_list.*.mimes' => 'File penyelesaian harus berformat: jpg, jpeg, png, pdf, doc, docx.',
            'file_penyelesaian_list.*.max' => 'Ukuran file penyelesaian maksimal 5MB.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'nama_berkas.max' => 'Nama berkas maksimal 100 karakter.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'signature-menyerahkan.required_if' => 'Tanda tangan yang menyerahkan wajib diisi ketika mengajukan berkas.',
            'signature-penerima.required_if' => 'Tanda tangan penerima wajib diisi ketika mengajukan berkas.',
        ]);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        // Create main layanan record
        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'jenislayananid' => $request->jenislayananid,
            'kategoritamuid' => $request->kategoritamuid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'asal' => $request->asal,
            'deskripsi_layanan' => $isPengaduan ? null : ($request->deskripsi_layanan ?? null),

            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,

            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string) $statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,

            'dokumen' => $dokumenFlag,
            'nama_berkas' => $dokumenFlag === 'YA' ? $request->nama_berkas : null,
            'jumlah_berkas' => $dokumenFlag === 'YA' ? $request->jumlah_berkas : null,
            'kelengkapan' => $dokumenFlag === 'YA' ? $request->kelengkapan : null,
            'kekurangan' => ($dokumenFlag === 'YA' && $request->kelengkapan === 'Tidak Lengkap') ? $request->kekurangan : null,
            'signature_menyerahkan' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-menyerahkan') ? $request->input('signature-menyerahkan') : $layananULT->signature_menyerahkan) : null,
            'signature_penerima' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-penerima') ? $request->input('signature-penerima') : $layananULT->signature_penerima) : null,
        ]);

        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja'])->findOrFail($id);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        $layananULT->update([
            'jenislayananid' => $request->jenislayananid,
            'kategoritamuid' => $request->kategoritamuid,
            'tanggal' => $request->tanggal,
            'nama' => $request->nama,
            'asal' => $request->asal,
            'deskripsi_layanan' => $isPengaduan ? null : ($request->deskripsi_layanan ?? null),

            'statustindaklanjutid' => $request->statustindaklanjutid,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,

            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string) $statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,

            'dokumen' => $dokumenFlag,
            'nama_berkas' => $dokumenFlag === 'YA' ? $request->nama_berkas : null,
            'jumlah_berkas' => $dokumenFlag === 'YA' ? $request->jumlah_berkas : null,
            'kelengkapan' => $dokumenFlag === 'YA' ? $request->kelengkapan : null,
            'kekurangan' => ($dokumenFlag === 'YA' && $request->kelengkapan === 'Tidak Lengkap') ? $request->kekurangan : null,
            'signature_menyerahkan' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-menyerahkan') ? $request->input('signature-menyerahkan') : $layananULT->signature_menyerahkan) : null,
            'signature_penerima' => $dokumenFlag === 'YA' ?
                ($request->filled('signature-penerima') ? $request->input('signature-penerima') : $layananULT->signature_penerima) : null,
        ]);

        // Sync klasifikasi layanan (many-to-many)
        if ($request->has('klasifikasi_layanan') && is_array($request->klasifikasi_layanan)) {
            $layananULT->klasifikasi_layanan()->sync($request->klasifikasi_layanan);
        }

        // Sync tim kerja (many-to-many)
        if ($request->has('tim_kerja') && is_array($request->tim_kerja)) {
            $layananULT->tim_kerja()->sync($request->tim_kerja);
        }

        // Handle deletion of existing penyelesaian files
        if ($request->has('delete_penyelesaian_ids') && is_array($request->delete_penyelesaian_ids)) {
            foreach ($request->delete_penyelesaian_ids as $fileId) {
                $file = \App\Models\LayananUltFilePenyelesaian::where('id', $fileId)
                    ->where('layananultid', $layananULT->id)
                    ->first();

                if ($file) {
                    // Delete physical file
                    if (Storage::disk('public')->exists($file->path_file)) {
                        Storage::disk('public')->delete($file->path_file);
                    }

                    // Delete database record
                    $file->delete();
                }
            }
        }

        // Handle file uploads for penyelesaian
        if ($request->hasFile('file_penyelesaian_list')) {
            foreach ($request->file('file_penyelesaian_list') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                    $filePath = $file->storeAs('dokumen-penyelesaian-pengaduan', $fileName, 'public');

                    \App\Models\LayananUltFilePenyelesaian::create([
                        'layananultid' => $layananULT->id,
                        'nama_file' => $originalName, // Nama file asli untuk tampilan
                        'path_file' => $filePath, // Path file yang sebenarnya di storage
                        'ukuran_file' => $file->getSize(),
                        'tipe_file' => $file->getClientMimeType(),
                    ]);
                }
            }
        }

        // Handle TandaTerima update/create
        if ($dokumenFlag === 'YA') {
            $tandaTerima = \App\Models\TandaTerima::where('layananultid', $layananULT->id)->first();

            if ($tandaTerima) {
                // Update existing TandaTerima
                $tandaTerima->update([
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            } else {
                // Create new TandaTerima
                \App\Models\TandaTerima::create([
                    'layananultid' => $layananULT->id,
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            }
        } else {
            // Delete TandaTerima if dokumen is set to TIDAK
            \App\Models\TandaTerima::where('layananultid', $layananULT->id)->delete();
        }

        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'telah diperbarui oleh '.auth()->user()->name.'.',
        ]);

        $klasifikasiNames = $layananULT->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
        $title = null;
        $message = null;

        if ($layananULT->statuspengaduanid == '1') {
            $title = 'Pengaduan Telah Dibuka';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah dibuka.';
        } elseif ($layananULT->statuspengaduanid == '2') {
            $title = 'Pengaduan Telah Ditutup';
            $message = 'Pengaduan terkait '.$klasifikasiNames.' telah ditutup.';
        }

        if ($title && $message) {
            \App\Events\NewNotification::dispatch(
                1, // user dengan role 1 SUPERADMIN
                '/ult/'.$layananULT->id.'/show',
                $title,
                $message
            );
        }

        return redirect()->route('ult.index')->with('success', 'Layanan ULT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $layananULT = \App\Models\LayananULT::with('file_penyelesaian_list')->findOrFail($id);

        // Delete all related files from storage
        if ($layananULT->file_penyelesaian_list) {
            foreach ($layananULT->file_penyelesaian_list as $filePenyelesaian) {
                if ($filePenyelesaian->path_file) {
                    Storage::disk('public')->delete($filePenyelesaian->path_file);
                }
            }
        }

        $layananULT->delete();

        return back()->with('success', 'Layanan ULT berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv,zip|max:51200', // allow zip up to 50MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx/xls/csv) atau ZIP (berisi Excel + folder dokumen-penyelesaian-pengaduan).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 50MB.',
        ]);

        $uploaded = $request->file('file');
        $extension = strtolower($uploaded->getClientOriginalExtension());

        try {
            $extraDirs = [];
            $import = null;

            if ($extension === 'zip') {
                $uuid = (string) Str::uuid();
                $baseRel = 'temp_zip_imports/'.$uuid; // relative to storage/app
                $basePath = storage_path('app/'.$baseRel);
                if (! is_dir($basePath)) {
                    mkdir($basePath, 0777, true);
                }

                // Simpan ZIP ke temp
                $zipStoredRel = $baseRel.'/source.zip';
                Storage::disk('local')->putFileAs($baseRel, $uploaded, 'source.zip');
                $zipPath = storage_path('app/'.$zipStoredRel);

                $zip = new ZipArchive;
                if ($zip->open($zipPath) !== true) {
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Gagal membuka file ZIP.');
                }
                if (! $zip->extractTo($basePath)) {
                    $zip->close();
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Gagal mengekstrak file ZIP.');
                }
                $zip->close();

                // Cari file Excel (pertama yang ditemukan .xlsx/.xls/.csv)
                $excelFileRel = null; // relative to storage/app
                $excelExtensions = ['xlsx', 'xls', 'csv'];
                $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii as $file) {
                    if ($file->isDir()) {
                        continue;
                    }
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, $excelExtensions)) {
                        $excelFileRel = $baseRel.'/'.substr($file->getPathname(), strlen($basePath) + 1);
                        break;
                    }
                }
                if (! $excelFileRel) {
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Tidak ditemukan file Excel di dalam ZIP.');
                }

                // Kumpulkan direktori file-penyelesaian-pengaduan (bisa lebih dari satu jika nested)
                $fileDirs = [];
                $rii2 = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii2 as $f) {
                    if ($f->isDir() && strtolower($f->getFilename()) === 'dokumen-penyelesaian-pengaduan') {
                        $fileDirs[] = $f->getPathname();
                    }
                }
                // Jika tidak ada folder khusus, tetap tambahkan root agar masih bisa cocok jika user taruh file di root
                if (empty($fileDirs)) {
                    $fileDirs[] = $basePath;
                }
                $extraDirs = $fileDirs;

                // Jalankan import menggunakan file Excel yang diekstrak
                $import = new \App\Imports\LayananULTImport(auth()->id(), $extraDirs);
                \Maatwebsite\Excel\Facades\Excel::import($import, $excelFileRel, 'local');

                // Cleanup ekstraksi setelah selesai
                $this->recursiveDelete($basePath);
            } else {
                // Import biasa hanya data
                $import = new \App\Imports\LayananULTImport(auth()->id());
                \Maatwebsite\Excel\Facades\Excel::import($import, $uploaded);
            }

            // Ambil ulang data terbaru untuk sinkron tanpa reload
            $jenis_layanan = \App\Models\JenisLayanan::all();

            if (in_array(auth()->user()->roles->id, [1, 4, 5, 7])) {
                $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian']);
            } else {
                $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja', 'kategori_tamu', 'file_penyelesaian'])
                    ->where('userid', auth()->user()->id);
            }

            $layananULT = $layananULT->orderByDesc('created_at')->get();

            if ($request->ajax() || $request->wantsJson()) {
                $html = view('layanan-ult.index', compact('layananULT', 'jenis_layanan'))->render();

                return response()->json([
                    'success' => true,
                    'message' => 'File berhasil diimpor.',
                    'imported_count' => $import?->importedCount,
                    'html' => $html,
                ]);
            }

            return back()->with('success', 'File berhasil diimpor. Total data yang diimpor: '.($import?->importedCount ?? 0).' records.');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal: '.$e->getMessage(),
                ], 422);
            }

            return back()->with('error', 'Import gagal: '.$e->getMessage());
        }
    }

    public function export(\Illuminate\Http\Request $request)
    {
        try {
            $filters = $request->only(['jenislayananid', 'query']);
            $filename = 'ult_'.date('Y-m-d-His').'.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\LayananULTExport(auth()->user(), $filters),
                $filename
            );

        } catch (\Exception $e) {
            \Log::error('Export error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Export gagal: '.$e->getMessage());
        }
    }

    /**
     * Delete specific file penyelesaian
     */
    public function deleteFilePenyelesaian($id)
    {
        try {
            $filePenyelesaian = \App\Models\LayananUltFilePenyelesaian::findOrFail($id);

            // Check authorization - only allow if user owns the layanan or is admin
            $layananULT = \App\Models\LayananULT::find($filePenyelesaian->layananultid);

            if (auth()->user()->roles->id !== 1 && auth()->user()->roles->id !== 5) {
                // Check if user owns the layanan
                if ($layananULT && $layananULT->userid !== auth()->user()->id) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
                }
            }

            // Delete the file from storage
            if ($filePenyelesaian->path_file) {
                Storage::disk('public')->delete($filePenyelesaian->path_file);
            }

            // Delete the record
            $filePenyelesaian->delete();

            return response()->json(['success' => true, 'message' => 'File penyelesaian berhasil dihapus']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
        }
    }

    /**
     * Recursively delete directory and all its contents
     */
    protected function recursiveDelete(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $file) {
            $file->isDir() ? rmdir($file->getRealPath()) : unlink($file->getRealPath());
        }
        rmdir($path);
    }
}
