<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\BuktiTindakLanjut;
use App\Events\NewNotification;
use App\Models\LogPengaduan;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive; // added for ZIP import
use Illuminate\Support\Str; // added for temp dir naming

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource (juga handle export jika ?export=1)
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $userid = auth()->user()->id;
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();

        $search = $request->get('query');
        $limit = $request->get('limit', 5);

        if (auth()->user()->roles->id === 1 || auth()->user()->roles->id === 5) {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja'
            ]);
        } else {
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja'
            ])->where('userid', $userid);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('identitas_pelapor', 'like', "%{$search}%")
                  ->orWhere('nama_instansi', 'like', "%{$search}%")
                  ->orWhere('deskripsi_pengaduan', 'like', "%{$search}%");
            });
        }
        if (!empty($request->platformid)) {
            $query->where('platformid', $request->platformid);
        }
        if (!empty($request->statuspengaduanid)) {
            $query->where('statuspengaduanid', $request->statuspengaduanid);
        }
        if (!empty($request->statustindaklanjutid)) {
            $query->where('statustindaklanjutid', $request->statustindaklanjutid);
        }

        // Jika diminta export
        if ($request->boolean('export')) {
            $filters = $request->only(['platformid','statuspengaduanid','statustindaklanjutid','query']);
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PengaduanExport(auth()->user(), $filters),
                'pengaduan_' . date('Y-m-d-His') . '.xlsx'
            );
        }

        $pengaduan = $query->orderByDesc('created_at')->paginate($limit);
        return view('pengaduan.index', compact('platform_pengaduan',  'status_pengaduan', 'pengaduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();
        $tim_kerja = \App\Models\TimKerja::all();

        return view('pengaduan.create', compact('platform_pengaduan', 'kategori_pelapor', 'klasifikasi_layanan', 'status_tindaklanjut', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation disesuaikan: deskripsi_tindaklanjut tetap visible dan opsional
        $request->validate([
            'platformid' => 'required|exists:platform_pengaduan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuspengaduanid' => 'required|exists:status_pengaduan,id',
            'statustindaklanjutid' => 'required|exists:status_tindaklanjut,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'nama_instansi' => 'required|max:100',
            'tanggal_pengaduan' => 'required|date',
            'deskripsi_pengaduan' => 'required',
            'deskripsi_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'tanggal_tindaklanjut' => 'required',
            'deskripsi_tindaklanjut' => 'required',
            'file_bukti_tindaklanjut' => 'nullable',
            'bukti_tindaklanjut_file_list' => 'required_if:file_bukti_tindaklanjut,1|array',
            'bukti_tindaklanjut_file_list.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xls,xlsx,zip',
            // identitas pelapor
            'identitas_pelapor_instagram' => 'required_if:platformid,1|max:100',
            'identitas_pelapor_whatsapp' => 'required_if:platformid,2|max:100',
            'identitas_pelapor_email' => 'required_if:platformid,3|max:100',
            'identitas_pelapor_lapor' => 'required_if:platformid,4|max:100',
            'identitas_pelapor_empat' => 'required_if:platformid,5|max:100',
            'identitas_pelapor_lainnya' => 'required_unless:platformid,1,2,3,4,5|max:100',
            'nomor_agenda' => 'required_if:platformid,5|max:100',
        ], [
            'platformid.required' => 'Platform harus dipilih.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'nama_instansi.required' => 'Nama instansi harus diisi.',
            'tanggal_pengaduan.required' => 'Tanggal pengaduan harus diisi.',
            'deskripsi_pengaduan.required' => 'Deskripsi pengaduan harus diisi.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian pengaduan harus diisi.',
            'deskripsi_penyelesaian_pengaduan.required_if' => 'Deskripsi penyelesaian pengaduan harus diisi.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindak lanjut harus diisi.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',
            'bukti_tindaklanjut_file_list.required_if' => 'Minimal satu file bukti tindak lanjut harus diunggah.',
            'bukti_tindaklanjut_file_list.array' => 'Format bukti tindak lanjut tidak valid.',
            'bukti_tindaklanjut_file_list.*.file' => 'Setiap bukti harus berupa file.',
            'bukti_tindaklanjut_file_list.*.max' => 'Ukuran file maksimal 10MB.',
            'bukti_tindaklanjut_file_list.*.mimes' => 'Format file tidak didukung, hanya jpg, jpeg, png, pdf, doc, docx, mp3, mp4, xls, xlsx, zip.',
            'nomor_agenda.required_if' => 'Nomor agenda harus diisi untuk platform ini.',
        ]);

        $identitasMap = [
            '1' => $request->identitas_pelapor_instagram,
            '2' => $request->identitas_pelapor_whatsapp,
            '3' => $request->identitas_pelapor_email,
            '4' => $request->identitas_pelapor_lapor,
            '5' => $request->identitas_pelapor_empat,
        ];
        $identitas = $identitasMap[$request->platformid] ?? $request->identitas_pelapor_lainnya;

        $buktiDokumenFlag = $request->boolean('file_bukti_tindaklanjut') ? 'ADA' : 'TIDAK';

        $pengaduan = Pengaduan::create([
            'userid' => auth()->id(),
            'platformid' => $request->platformid,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'statuspengaduanid' => $request->statuspengaduanid,
            'statustindaklanjutid' => $request->statustindaklanjutid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal_pengaduan' => $request->tanggal_pengaduan,
            'identitas_pelapor' => $identitas,
            'nama_instansi' => $request->nama_instansi,
            'nomor_agenda' => $request->platformid == 5 ? $request->nomor_agenda : null,
            'tanggal_penyelesaian_pengaduan' => $request->statuspengaduanid == '2' ? $request->tanggal_penyelesaian_pengaduan : null,
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
            'bukti_dokumen_tindaklanjut' => $request->statustindaklanjutid == '1' ? $buktiDokumenFlag : 'TIDAK',
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'deskripsi_penyelesaian_pengaduan' => $request->statuspengaduanid == '2' ? $request->deskripsi_penyelesaian_pengaduan : null,
        ]);

        if ($request->boolean('file_bukti_tindaklanjut') && $request->hasFile('bukti_tindaklanjut_file_list')) {
            foreach ($request->file('bukti_tindaklanjut_file_list') as $file) {
                if (!$file) continue;

                // Simpan file (tetap di dalam folder) dan ambil hanya nama file + ekstensi
                $storedPath = $file->store('dokumen-bukti-tindaklanjut', 'public');
                BuktiTindakLanjut::create([
                    'pengaduanid' => $pengaduan->id,
                    'file_name' => basename($storedPath),
                ]);
            }
        }

        if ($pengaduan->statuspengaduanid == '2') {
            NewNotification::dispatch(
                1, // user dengan role 1 SUPERADMIN
                '/pengaduan/' . $pengaduan->id . '/show',
                'Pengaduan Telah Ditutup', 
                'Pengaduan terkait ' . $pengaduan->klasifikasi_layanan->nama_klasifikasi . ' telah ditutup.'
            );
        }

        LogPengaduan::create([
            'pengaduanid' => $pengaduan->id,
            'activity' => 'created',
            'description' => 'Pengaduan dibuat oleh ' . auth()->user()->name . '.'
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::with([
            'user',
            'kategori_pelapor',
            'klasifikasi_layanan',
            'status_tindak_lanjut', // fixed wrong 'status_layanan'
            'status_pengaduan',
            'tim_kerja',
            'bukti_tindaklanjut'
        ])->findOrFail($id);
        $logs = \App\Models\LogPengaduan::where('pengaduanid', $id)->orderByDesc('created_at')->get();

        return view('pengaduan.detail', compact('pengaduan', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::findOrFail($id);
        $platform_pengaduan = \App\Models\PlatformPengaduan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::all();
        $tim_kerja = \App\Models\TimKerja::all();
        $status_pengaduan = \App\Models\StatusPengaduan::all();

        return view('pengaduan.edit', compact('pengaduan', 'platform_pengaduan', 'kategori_pelapor', 'klasifikasi_layanan', 'status_tindaklanjut', 'tim_kerja', 'status_pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Validasi disesuaikan dengan create: tanggal_tindaklanjut required, deskripsi_tindaklanjut required
        $request->validate([
            'platformid' => 'required|exists:platform_pengaduan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'statuspengaduanid' => 'required|exists:status_pengaduan,id',
            'statustindaklanjutid' => 'required|exists:status_tindaklanjut,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'nama_instansi' => 'required|max:100',
            'tanggal_pengaduan' => 'required|date',
            'deskripsi_pengaduan' => 'required',
            'deskripsi_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'tanggal_penyelesaian_pengaduan' => 'required_if:statuspengaduanid,2',
            'tanggal_tindaklanjut' => 'required',
            'deskripsi_tindaklanjut' => 'required',
            'file_bukti_tindaklanjut' => 'nullable',
            'bukti_tindaklanjut_file_list' => 'array',
            'bukti_tindaklanjut_file_list.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,mp3,mp4,xls,xlsx',
            'identitas_pelapor_instagram' => 'required_if:platformid,1|max:100',
            'identitas_pelapor_whatsapp' => 'required_if:platformid,2|max:100',
            'identitas_pelapor_email' => 'required_if:platformid,3|max:100|email',
            'identitas_pelapor_lapor' => 'required_if:platformid,4|max:100',
            'identitas_pelapor_empat' => 'required_if:platformid,5|max:100',
            'identitas_pelapor_lainnya' => 'required_unless:platformid,1,2,3,4,5|max:100',
            'nomor_agenda' => 'required_if:platformid,5|max:100',
        ], [
            'platformid.required' => 'Platform harus dipilih.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'statuspengaduanid.required' => 'Status pengaduan harus dipilih.',
            'statustindaklanjutid.required' => 'Status tindak lanjut harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'nama_instansi.required' => 'Nama instansi harus diisi.',
            'tanggal_pengaduan.required' => 'Tanggal pengaduan harus diisi.',
            'deskripsi_pengaduan.required' => 'Deskripsi pengaduan harus diisi.',
            'tanggal_penyelesaian_pengaduan.required_if' => 'Tanggal penyelesaian pengaduan harus diisi.',
            'deskripsi_penyelesaian_pengaduan.required_if' => 'Deskripsi penyelesaian pengaduan harus diisi.',
            'tanggal_tindaklanjut.required' => 'Tanggal tindak lanjut harus diisi.',
            'deskripsi_tindaklanjut.required' => 'Deskripsi tindak lanjut harus diisi.',
            'bukti_tindaklanjut_file_list.array' => 'Format bukti tindak lanjut tidak valid.',
            'bukti_tindaklanjut_file_list.*.file' => 'Setiap bukti harus berupa file.',
            'bukti_tindaklanjut_file_list.*.max' => 'Ukuran file maksimal 10MB.',
            'bukti_tindaklanjut_file_list.*.mimes' => 'Format file tidak didukung.',
            'nomor_agenda.required_if' => 'Nomor agenda harus diisi untuk platform ini.',
        ]);

        $identitasMap = [
            '1' => $request->identitas_pelapor_instagram,
            '2' => $request->identitas_pelapor_whatsapp,
            '3' => $request->identitas_pelapor_email,
            '4' => $request->identitas_pelapor_lapor,
            '5' => $request->identitas_pelapor_empat,
        ];
        $identitas = $identitasMap[$request->platformid] ?? $request->identitas_pelapor_lainnya;

        $buktiDokumenFlag = $request->boolean('file_bukti_tindaklanjut') ? 'ADA' : 'TIDAK';

        $pengaduan->update([
            // userid tidak diubah karena user pembuat tidak boleh berubah
            'platformid' => $request->platformid,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'statuspengaduanid' => $request->statuspengaduanid,
            'statustindaklanjutid' => $request->statustindaklanjutid,
            'timkerjaid' => $request->timkerjaid,
            'tanggal_pengaduan' => $request->tanggal_pengaduan,
            'identitas_pelapor' => $identitas,
            'nama_instansi' => $request->nama_instansi,
            'nomor_agenda' => $request->platformid == 5 ? $request->nomor_agenda : null,
            'tanggal_penyelesaian_pengaduan' => $request->statuspengaduanid == '2' ? $request->tanggal_penyelesaian_pengaduan : null,
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut,
            'bukti_dokumen_tindaklanjut' => $request->statustindaklanjutid == '1' ? $buktiDokumenFlag : 'TIDAK',
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut,
            'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
            'deskripsi_penyelesaian_pengaduan' => $request->statuspengaduanid == '2' ? $request->deskripsi_penyelesaian_pengaduan : null,
        ]);

        // Hapus file dicentang
        $deleteIds = array_filter((array)$request->input('delete_bukti_ids', []), fn($v)=>is_numeric($v));
        if ($deleteIds) {
            $filesToDelete = BuktiTindakLanjut::where('pengaduanid', $pengaduan->id)
                ->whereIn('id', $deleteIds)
                ->get();
            foreach ($filesToDelete as $f) {
                Storage::disk('public')->delete('dokumen-bukti-tindaklanjut/' . $f->file_name);
                $f->delete();
            }
        }

        // Jika status tindak lanjut bukan '1', hapus semua file bukti yang ada
        if ($request->statustindaklanjutid != '1') {
            $existingFiles = BuktiTindakLanjut::where('pengaduanid', $pengaduan->id)->get();
            foreach ($existingFiles as $f) {
                Storage::disk('public')->delete('dokumen-bukti-tindaklanjut/' . $f->file_name);
                $f->delete();
            }
        }

        // Upload file baru jika ada (hanya jika status = '1')
        if ($request->statustindaklanjutid == '1' && $request->boolean('file_bukti_tindaklanjut') && $request->hasFile('bukti_tindaklanjut_file_list')) {
            foreach ($request->file('bukti_tindaklanjut_file_list') as $file) {
                if (!$file) continue;
                $stored = $file->store('dokumen-bukti-tindaklanjut', 'public');
                BuktiTindakLanjut::create([
                    'pengaduanid' => $pengaduan->id,
                    'file_name' => basename($stored),
                ]);
            }
        }

        // Re-calc flag bukti_dokumen_tindaklanjut
        $hasFiles = BuktiTindakLanjut::where('pengaduanid', $pengaduan->id)->exists();
        $finalFlag = ($request->statustindaklanjutid == '1' && $hasFiles) ? 'ADA' : 'TIDAK';
        $pengaduan->update(['bukti_dokumen_tindaklanjut' => $finalFlag]);

        if ($pengaduan->statuspengaduanid == '2') {
            NewNotification::dispatch(
                1,
                '/pengaduan/' . $pengaduan->id . '/show',
                'Pengaduan Telah Ditutup', 
                'Pengaduan terkait ' . $pengaduan->klasifikasi_layanan->nama_klasifikasi . ' telah ditutup.'
            );
        }

        LogPengaduan::create([
            'pengaduanid' => $pengaduan->id,
            'activity' => 'updated',
            'description' => 'Pengaduan diubah oleh ' . auth()->user()->name . '.'
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengaduan = \App\Models\Pengaduan::with('bukti_tindaklanjut')->findOrFail($id);

        // Hapus dulu semua file bukti sebelum (atau kalau ada FK cascade) pengaduan dihapus
        foreach ($pengaduan->bukti_tindaklanjut as $bukti) {
            $path = 'dokumen-bukti-tindaklanjut/' . $bukti->file_name;
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $bukti->delete();
        }

        // (Opsional) hapus log terkait
        \App\Models\LogPengaduan::where('pengaduanid', $pengaduan->id)->delete();

        $pengaduan->delete();

        return back()->with('success', 'Pengaduan dan file bukti berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv,zip|max:51200', // allow zip up to 50MB
        ], [
            'file.required' => 'File tidak boleh kosong.',
            'file.mimes' => 'File harus berupa Excel (xlsx/xls/csv) atau ZIP (berisi Excel + folder dokumen-bukti-tindaklanjut).',
            'file.max' => 'Ukuran file tidak boleh lebih dari 50MB.',
        ]);

        $uploaded = $request->file('file');
        $extension = strtolower($uploaded->getClientOriginalExtension());

        try {
            $extraDirs = [];
            $import = null;

            if ($extension === 'zip') {
                $uuid = (string) Str::uuid();
                $baseRel = 'temp_zip_imports/' . $uuid; // relative to storage/app
                $basePath = storage_path('app/' . $baseRel);
                if (!is_dir($basePath)) mkdir($basePath, 0777, true);

                // Simpan ZIP ke temp
                $zipStoredRel = $baseRel . '/source.zip';
                Storage::disk('local')->putFileAs($baseRel, $uploaded, 'source.zip');
                $zipPath = storage_path('app/' . $zipStoredRel);

                $zip = new ZipArchive();
                if ($zip->open($zipPath) !== true) {
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Gagal membuka file ZIP.');
                }
                if (!$zip->extractTo($basePath)) {
                    $zip->close();
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Gagal mengekstrak file ZIP.');
                }
                $zip->close();

                // Cari file Excel (pertama yang ditemukan .xlsx/.xls/.csv)
                $excelFileRel = null; // relative to storage/app
                $excelExtensions = ['xlsx','xls','csv'];
                $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii as $file) {
                    if ($file->isDir()) continue;
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, $excelExtensions)) {
                        $excelFileRel = $baseRel . '/' . substr($file->getPathname(), strlen($basePath) + 1);
                        break;
                    }
                }
                if (!$excelFileRel) {
                    $this->recursiveDelete($basePath);
                    throw new \Exception('Tidak ditemukan file Excel di dalam ZIP.');
                }

                // Kumpulkan direktori dokumen-bukti-tindaklanjut (bisa lebih dari satu jika nested)
                $buktiDirs = [];
                $rii2 = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS));
                foreach ($rii2 as $f) {
                    if ($f->isDir() && strtolower($f->getFilename()) === 'dokumen-bukti-tindaklanjut') {
                        $buktiDirs[] = $f->getPathname();
                    }
                }
                // Jika tidak ada folder khusus, tetap tambahkan root agar masih bisa cocok jika user taruh file di root
                if (empty($buktiDirs)) $buktiDirs[] = $basePath;
                $extraDirs = $buktiDirs;

                // Jalankan import menggunakan file Excel yang diekstrak
                $import = new \App\Imports\PengaduanImport(auth()->id(), $extraDirs);
                Excel::import($import, $excelFileRel, 'local');

                // Cleanup ekstraksi setelah selesai
                $this->recursiveDelete($basePath);
            } else {
                // Import biasa hanya data
                $import = new \App\Imports\PengaduanImport(auth()->id());
                Excel::import($import, $uploaded);
            }

            // Ambil ulang data terbaru (mirip index) untuk sinkron tanpa reload
            $userid = auth()->id();
            $limit = (int) $request->get('limit', 5);
            $search = $request->get('query');
            $query = \App\Models\Pengaduan::with([
                'user',
                'kategori_pelapor',
                'klasifikasi_layanan',
                'status_tindak_lanjut',
                'status_pengaduan',
                'tim_kerja'
            ]);

            if (auth()->user()->roles->id !== 1 && auth()->user()->roles->id !== 5) {
                $query->where('userid', $userid);
            }

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('identitas_pelapor', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            }
            if ($request->filled('platformid')) {
                $query->where('platformid', $request->platformid);
            }
            if ($request->filled('statuspengaduanid')) {
                $query->where('statuspengaduanid', $request->statuspengaduanid);
            }

            $pengaduan = $query->orderByDesc('created_at')->paginate($limit);

            if ($request->ajax() || $request->wantsJson()) {
                // Tambah variabel yang dibutuhkan oleh view index
                $platform_pengaduan = \App\Models\PlatformPengaduan::all();
                $status_pengaduan = \App\Models\StatusPengaduan::all();
                $html = view('pengaduan.index', compact('pengaduan', 'platform_pengaduan', 'status_pengaduan'))->render();
                return response()->json([
                    'success' => true,
                    'message' => 'File berhasil diimpor.',
                    'imported_count' => $import?->importedCount,
                    'html' => $html,
                    'pagination' => [
                        'current_page' => $pengaduan->currentPage(),
                        'last_page' => $pengaduan->lastPage(),
                        'total' => $pengaduan->total(),
                    ]
                ]);
            }

            return back()->with('success', 'File berhasil diimpor.');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import gagal: ' . $e->getMessage(),
                ], 422);
            }
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    protected function recursiveDelete(string $path): void
    {
        if (!is_dir($path)) return;
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : @unlink($file->getPathname());
        }
        @rmdir($path);
    }
}