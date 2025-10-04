<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $jenis_layanan = \App\Models\JenisLayanan::all();

        $limit = $request->get('limit', 5);
        $search = $request->get('query');

        if (auth()->user()->roles->id === 1  || auth()->user()->roles->id === 5) {
            $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja','tanda_terima']);
        } else {
            $layananULT = \App\Models\LayananULT::with(['jenis_layanan', 'klasifikasi_layanan', 'tim_kerja','tanda_terima'])
                ->where('userid', auth()->user()->id);
        }

        if ($request->filled('jenislayananid')) {
            $layananULT->where('jenislayananid', $request->jenislayananid);
        }

        if ($search) {
            $layananULT->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_layanan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_pengaduan', 'like', '%' . $search . '%');
            });
        }

        // Jika diminta export
        if ($request->boolean('export')) {
            $filters = $request->only(['klasifikasi','query']);
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\LayananULTExport(auth()->user(), $filters),
                'layanan-ult_' . date('Y-m-d-His') . '.xlsx'
            );
        }

        $layananULT = $layananULT->orderByDesc('created_at')->paginate($limit)->withQueryString();

        return view('layanan-ult.index', compact('layananULT', 'jenis_layanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status_pengaduan = \App\Models\StatusPengaduan::all();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::all();
        $jenis_layanan = \App\Models\JenisLayanan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();

        return view('layanan-ult.create', compact('status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_pelapor', 'klasifikasi_layanan', 'tim_kerja'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenislayananid' => 'required|exists:jenis_layanan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal_masuk' => 'required|date',
            'nama' => 'required|max:100',
            'nama_instansi' => 'required|max:100',

            'statuspengaduanid' => 'nullable|required_if:jenislayananid,1|exists:status_pengaduan,id',
            'tanggal_pengaduan' => 'nullable|required_if:jenislayananid,1|date',
            'deskripsi_layanan' => 'required_unless:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',

            'deskripsi_penyelesaian_pengaduan' => 'nullable|required_if:statuspengaduanid,2',
            // 'tanggal_penyelesaian_pengaduan' is present in form but not in schema; keep optional and ignore

            'statustindaklanjutid' => 'required_if:jenislayananid,1|exists:status_tindaklanjut,id',
            'tanggal_tindaklanjut' => 'required_if:jenislayananid,1',
            'deskripsi_tindaklanjut' => 'required_if:jenislayananid,1',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA|in:Lengkap,Tidak Lengkap',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'signature-menyerahkan' => 'required_if:dokumen,YA',
            'signature-penerima' => 'required_if:dokumen,YA',
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'tanggal_masuk.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama pelapor harus diisi.',
            'nama.max' => 'Nama pelapor tidak boleh lebih dari 100 karakter.',
            'nama_instansi.required' => 'Asal / Nama PT / Nama Instansi harus diisi.',
            'nama_instansi.max' => 'Asal / Nama PT / Nama Instansi tidak boleh lebih dari 100 karakter.',
            'deskripsi_layanan.required_unless' => 'Deskripsi layanan harus diisi untuk layanan selain Pengaduan.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',

            'tanggal_pengaduan.required_if' => 'Tanggal pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'deskripsi_penyelesaian_pengaduan.required_if' => 'Deskripsi penyelesaian harus diisi saat status pengaduan ditutup.',

            'statustindaklanjutid.required_if' => 'Status tindak lanjut harus dipilih untuk pengaduan.',
            'tanggal_tindaklanjut.required_if' => 'Tanggal tindak lanjut harus diisi untuk pengaduan.',
            'deskripsi_tindaklanjut.required_if' => 'Deskripsi tindak lanjut harus diisi untuk pengaduan.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'jumlah_berkas.integer' => 'Jumlah berkas harus berupa angka.',
            'jumlah_berkas.min' => 'Jumlah berkas minimal 1.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kelengkapan.in' => 'Pilihan kelengkapan berkas tidak valid.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
            'signature-menyerahkan.required_if' => 'Tanda tangan yang menyerahkan wajib diisi ketika mengajukan berkas.',
            'signature-penerima.required_if' => 'Tanda tangan penerima wajib diisi ketika mengajukan berkas.',
        ]);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        $layananULT = \App\Models\LayananULT::create([
            'userid' => auth()->user()->id,
            'jenislayananid' => $request->jenislayananid,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'statustindaklanjutid' => $isPengaduan ? $request->statustindaklanjutid : null,
            'tanggal_masuk' => $request->tanggal_masuk,
            'nama' => $request->nama,
            'nama_instansi' => $request->nama_instansi,
            'dokumen' => $dokumenFlag,
            'signature_menyerahkan' => $request->input('signature-menyerahkan'),
            'signature_penerima' => $request->input('signature-penerima'),
            'tanggal_pengaduan' => $isPengaduan ? $request->tanggal_pengaduan : null,
            'deskripsi_layanan' => $isPengaduan ? null : ($request->deskripsi_layanan ?? null),
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string)$statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,
            'deskripsi_penyelesaian_pengaduan' => ($isPengaduan && (string)$statusId === '2') ? ($request->deskripsi_penyelesaian_pengaduan ?? null) : null,
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut ?: null,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,
        ]);
        
        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'created',
            'description' => 'telah ditambahkan oleh ' . auth()->user()->name . '.',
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

        return redirect()->route('ult.index')->with('success', 'Layanan ULT berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $layananULT = \App\Models\LayananULT::with(['klasifikasi_layanan', 'tim_kerja', 'tanda_terima', 'jenis_layanan', 'kategori_pelapor'])->findOrFail($id);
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
        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);
        $status_pengaduan = \App\Models\StatusPengaduan::all();
        $status_tindaklanjut = \App\Models\StatusTindakLanjut::all();
        $jenis_layanan = \App\Models\JenisLayanan::all();
        $kategori_pelapor = \App\Models\KategoriPelapor::all();
        $klasifikasi_layanan = \App\Models\KlasifikasiLayanan::all();
        $tim_kerja = \App\Models\TimKerja::all();
        return view('layanan-ult.edit', compact('layananULT', 'status_pengaduan', 'status_tindaklanjut', 'jenis_layanan', 'kategori_pelapor', 'klasifikasi_layanan', 'tim_kerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenislayananid' => 'required|exists:jenis_layanan,id',
            'kategoripelaporid' => 'required|exists:kategori_pelapor,id',
            'klasifikasilayananid' => 'required|exists:klasifikasi_layanan,id',
            'timkerjaid' => 'required|exists:tim_kerja,id',
            'tanggal_masuk' => 'required|date',
            'nama' => 'required|max:100',
            'nama_instansi' => 'required|max:100',

            'statuspengaduanid' => 'nullable|required_if:jenislayananid,1|exists:status_pengaduan,id',
            'tanggal_pengaduan' => 'nullable|required_if:jenislayananid,1|date',
            'deskripsi_layanan' => 'required_unless:jenislayananid,1',
            'deskripsi_pengaduan' => 'required_if:jenislayananid,1',
            // 'tanggal_penyelesaian_pengaduan' is present in form but not in schema; keep optional and ignore
            'deskripsi_penyelesaian_pengaduan' => 'nullable|required_if:statuspengaduanid,2',

            'statustindaklanjutid' => 'nullable|required_if:jenislayananid,1|exists:status_tindaklanjut,id',
            'tanggal_tindaklanjut' => 'nullable|date',
            'deskripsi_tindaklanjut' => 'nullable',

            'nama_berkas' => 'required_if:dokumen,YA|max:100',
            'jumlah_berkas' => 'required_if:dokumen,YA',
            'kelengkapan' => 'required_if:dokumen,YA|in:Lengkap,Tidak Lengkap',
            'kekurangan' => 'required_if:kelengkapan,Tidak Lengkap',
            'signature-menyerahkan' => 'nullable',
            'signature-penerima' => 'nullable',
        ], [
            'jenislayananid.required' => 'Jenis layanan harus dipilih.',
            'kategoripelaporid.required' => 'Kategori pelapor harus dipilih.',
            'klasifikasilayananid.required' => 'Klasifikasi layanan harus dipilih.',
            'timkerjaid.required' => 'Tim kerja harus dipilih.',
            'tanggal_masuk.required' => 'Tanggal harus diisi.',
            'nama.required' => 'Nama pelapor harus diisi.',
            'nama.max' => 'Nama pelapor tidak boleh lebih dari 100 karakter.',
            'nama_instansi.required' => 'Asal / Nama PT / Nama Instansi harus diisi.',
            'nama_instansi.max' => 'Asal / Nama PT / Nama Instansi tidak boleh lebih dari 100 karakter.',

            'statuspengaduanid.required_if' => 'Status pengaduan harus dipilih untuk jenis layanan Pengaduan.',
            'tanggal_pengaduan.required_if' => 'Tanggal pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'deskripsi_layanan.required_unless' => 'Deskripsi layanan harus diisi untuk layanan selain Pengaduan.',
            'deskripsi_pengaduan.required_if' => 'Deskripsi pengaduan harus diisi untuk jenis layanan Pengaduan.',
            'deskripsi_penyelesaian_pengaduan.required_if' => 'Deskripsi penyelesaian harus diisi saat status pengaduan ditutup.',

            'statustindaklanjutid.required_if' => 'Status tindak lanjut harus dipilih untuk pengaduan.',

            'nama_berkas.required_if' => 'Nama berkas harus diisi.',
            'jumlah_berkas.required_if' => 'Jumlah berkas harus diisi.',
            'jumlah_berkas.integer' => 'Jumlah berkas harus berupa angka.',
            'jumlah_berkas.min' => 'Jumlah berkas minimal 1.',
            'kelengkapan.required_if' => 'Kelengkapan berkas harus dipilih.',
            'kelengkapan.in' => 'Pilihan kelengkapan berkas tidak valid.',
            'kekurangan.required_if' => 'Kekurangan berkas harus diisi jika kelengkapan adalah Tidak Lengkap.',
        ]);

        $layananULT = \App\Models\LayananULT::with('tanda_terima')->findOrFail($id);

        $isPengaduan = (string) $request->jenislayananid === '1';
        $statusId = $request->statuspengaduanid;
        $dokumenFlag = ($request->input('dokumen') === 'YA') ? 'YA' : 'TIDAK';

        $layananULT->update([
            'jenislayananid' => $request->jenislayananid,
            'kategoripelaporid' => $request->kategoripelaporid,
            'klasifikasilayananid' => $request->klasifikasilayananid,
            'timkerjaid' => $request->timkerjaid,
            'statuspengaduanid' => $isPengaduan ? $statusId : null,
            'statustindaklanjutid' => $isPengaduan ? $request->statustindaklanjutid : null,
            'tanggal_masuk' => $request->tanggal_masuk,
            'nama' => $request->nama,
            'nama_instansi' => $request->nama_instansi,
            'dokumen' => $dokumenFlag,
            'signature_menyerahkan' => $request->filled('signature-menyerahkan') ? $request->input('signature-menyerahkan') : $layananULT->signature_menyerahkan,
            'signature_penerima' => $request->filled('signature-penerima') ? $request->input('signature-penerima') : $layananULT->signature_penerima,
            'tanggal_pengaduan' => $isPengaduan ? $request->tanggal_pengaduan : null,
            'deskripsi_layanan' => $isPengaduan ? null : ($request->deskripsi_layanan ?? null),
            'deskripsi_pengaduan' => $isPengaduan ? ($request->deskripsi_pengaduan ?? null) : null,
            'tanggal_penyelesaian_pengaduan' => ($isPengaduan && (string)$statusId === '2') ? ($request->tanggal_penyelesaian_pengaduan ?? null) : null,
            'deskripsi_penyelesaian_pengaduan' => ($isPengaduan && (string)$statusId === '2') ? ($request->deskripsi_penyelesaian_pengaduan ?? null) : null,
            'tanggal_tindaklanjut' => $request->tanggal_tindaklanjut ?: null,
            'deskripsi_tindaklanjut' => $request->deskripsi_tindaklanjut ?: null,
        ]);

        if ($dokumenFlag === 'YA') {
            if ($layananULT->tanda_terima) {
                $layananULT->tanda_terima->update([
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            } else {
                \App\Models\TandaTerima::create([
                    'layananultid' => $layananULT->id,
                    'nama_berkas' => $request->nama_berkas,
                    'jumlah_berkas' => $request->jumlah_berkas,
                    'kelengkapan' => $request->kelengkapan,
                    'kekurangan' => $request->kekurangan,
                ]);
            }
        } else {
            if ($layananULT->tanda_terima) {
                $layananULT->tanda_terima->delete();
            }
        }

        \App\Models\LogLayananULT::create([
            'layananultid' => $layananULT->id,
            'userid' => auth()->user()->id,
            'activity' => 'updated',
            'description' => 'telah diperbarui oleh ' . auth()->user()->name . '.',
        ]);

        return redirect()->route('ult.index')->with('success', 'Layanan ULT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $layananULT = \App\Models\LayananULT::findOrFail($id);
        $layananULT->delete();

        return back()->with('success', 'Layanan ULT berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls'
        ], [
            'file.required' => 'File harus diunggah.',
            'file.file' => 'File tidak valid.',
            'file.mimes' => 'Hanya file dengan format xlsx, csv, atau xls yang diperbolehkan.'
        ]);

        $file = $request->file('file');
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\LayananULTImport, $file);

        return back()->with('success', 'File berhasil diimpor.');
    }
}
