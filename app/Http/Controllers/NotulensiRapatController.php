<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MenampilkanBerkas;
use App\Models\FileDokumentasiRapat;
use App\Models\FileRapat;
use App\Models\NotulensiRapat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class NotulensiRapatController extends Controller
{
    use MenampilkanBerkas;

    /** Input form => [folder di disk public, model] */
    private const BERKAS = [
        'file_dokumentasi_list' => [FileDokumentasiRapat::FOLDER, FileDokumentasiRapat::class],
        'file_rapat_list' => [FileRapat::FOLDER, FileRapat::class],
    ];

    public function index()
    {
        return view('notulensi-rapat.index');
    }

    public function getData(Request $request)
    {
        $query = \App\Models\NotulensiRapat::query();

        // Selain Superadmin hanya melihat data miliknya
        if (! auth()->user()->isSuperadmin()) {
            $query->where('user_id', auth()->id());
        }

        $query->orderBy('created_at');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('nama_rapat', function ($item) {
                return $item->nama_rapat;
            })
            ->addColumn('tanggal_rapat', function ($item) {
                return \Carbon\Carbon::parse($item->tanggal_rapat)->translatedFormat('l, d F Y');
            })
            ->addColumn('waktu_rapat', function ($item) {
                return date('H:i', strtotime($item->tanggal_rapat)).' WIB';
            })
            ->addColumn('nama_pemimpin_rapat', function ($item) {
                return $item->nama_pemimpin_rapat;
            })
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'notulensi-rapat',
                    'accessName' => 'manage-notulensi-rapat',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('notulensi-rapat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rapat' => 'required|max:255',
            'tanggal_rapat' => 'required|date',
            'nama_pemimpin_rapat' => 'required|max:255',
            'peserta_rapat' => 'required',
            'deskripsi' => 'nullable',
            'file_dokumentasi_list.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|extensions:jpg,jpeg,png,mp4|max:10240',
            'file_rapat_list.*' => 'nullable|file|mimes:pdf|extensions:pdf|max:51200',
        ], [
            'nama_rapat.required' => 'Nama rapat harus diisi.',
            'nama_rapat.max' => 'Nama rapat tidak boleh lebih dari 255 karakter.',
            'tanggal_rapat.required' => 'Tanggal rapat harus diisi.',
            'tanggal_rapat.date' => 'Tanggal rapat harus berupa tanggal yang valid.',
            'nama_pemimpin_rapat.required' => 'Nama pemimpin rapat harus diisi.',
            'nama_pemimpin_rapat.max' => 'Nama pemimpin rapat tidak boleh lebih dari 255 karakter.',
            'peserta_rapat.required' => 'Peserta rapat harus diisi.',
            'file_dokumentasi_list.*.file' => 'Setiap file dokumentasi harus berupa file yang valid.',
            'file_dokumentasi_list.*.mimes' => 'Format file dokumentasi harus berupa jpg, jpeg, png, atau mp4.',
            'file_dokumentasi_list.*.extensions' => 'Format file dokumentasi harus berupa jpg, jpeg, png, atau mp4.',
            'file_dokumentasi_list.*.max' => 'Ukuran file dokumentasi tidak boleh lebih dari 10MB.',
            'file_rapat_list.*.file' => 'Setiap file rapat harus berupa file yang valid.',
            'file_rapat_list.*.mimes' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.extensions' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.max' => 'Ukuran file rapat tidak boleh lebih dari 50MB.',
        ]);

        $notulensi = NotulensiRapat::create(['user_id' => auth()->id()] + $validated);

        $this->simpanBerkas($request, $notulensi);

        return redirect()->route('notulensi-rapat.index')->with('success', 'Notulensi rapat berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $notulensi_rapat = NotulensiRapat::with(['fileDokumentasiRapat', 'fileRapat'])->findOrFail($id);
        Gate::authorize('view', $notulensi_rapat);

        return view('notulensi-rapat.show', compact('notulensi_rapat'));
    }

    public function edit(string $id)
    {
        $notulensi_rapat = NotulensiRapat::with(['fileDokumentasiRapat', 'fileRapat'])->findOrFail($id);
        Gate::authorize('update', $notulensi_rapat);

        return view('notulensi-rapat.edit', compact('notulensi_rapat'));
    }

    public function update(Request $request, string $id)
    {
        $notulensi_rapat = NotulensiRapat::findOrFail($id);
        Gate::authorize('update', $notulensi_rapat);

        $validated = $request->validate([
            'nama_rapat' => 'required|max:255',
            'tanggal_rapat' => 'required|date',
            'nama_pemimpin_rapat' => 'required|max:255',
            'peserta_rapat' => 'required',
            'deskripsi' => 'nullable',
            'file_dokumentasi_list.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|extensions:jpg,jpeg,png,mp4|max:10240',
            'file_rapat_list.*' => 'nullable|file|mimes:pdf|extensions:pdf|max:51200',
        ], [
            'nama_rapat.required' => 'Nama rapat harus diisi.',
            'nama_rapat.max' => 'Nama rapat tidak boleh lebih dari 255 karakter.',
            'tanggal_rapat.required' => 'Tanggal rapat harus diisi.',
            'tanggal_rapat.date' => 'Tanggal rapat harus berupa tanggal yang valid.',
            'nama_pemimpin_rapat.required' => 'Nama pemimpin rapat harus diisi.',
            'nama_pemimpin_rapat.max' => 'Nama pemimpin rapat tidak boleh lebih dari 255 karakter.',
            'peserta_rapat.required' => 'Peserta rapat harus diisi.',
            'file_dokumentasi_list.*.file' => 'Setiap file dokumentasi harus berupa file yang valid.',
            'file_dokumentasi_list.*.mimes' => 'Format file dokumentasi harus berupa jpg, jpeg, png, atau mp4.',
            'file_dokumentasi_list.*.extensions' => 'Format file dokumentasi harus berupa jpg, jpeg, png, atau mp4.',
            'file_dokumentasi_list.*.max' => 'Ukuran file dokumentasi tidak boleh lebih dari 10MB.',
            'file_rapat_list.*.file' => 'Setiap file rapat harus berupa file yang valid.',
            'file_rapat_list.*.mimes' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.extensions' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.max' => 'Ukuran file rapat tidak boleh lebih dari 50MB.',
        ]);

        $notulensi_rapat->update($validated);

        $this->simpanBerkas($request, $notulensi_rapat);

        return redirect()->route('notulensi-rapat.index')->with('success', 'Notulensi rapat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $notulensi_rapat = NotulensiRapat::findOrFail($id);
        Gate::authorize('delete', $notulensi_rapat);

        // Delete all related files from storage
        foreach ($notulensi_rapat->fileDokumentasiRapat->concat($notulensi_rapat->fileRapat) as $file) {
            Storage::disk('public')->delete($file->path());
        }

        $notulensi_rapat->delete();

        return back()->with('success', 'Notulensi rapat berhasil dihapus.');
    }

    public function deleteFileDokumentasi(string $id)
    {
        $file = FileDokumentasiRapat::findOrFail($id);
        Gate::authorize('update', $file->notulensiRapat);

        // Delete from storage
        Storage::disk('public')->delete($file->path());

        // Delete from database
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File dokumentasi berhasil dihapus.']);
    }

    public function deleteFileRapat(string $id)
    {
        $file = FileRapat::findOrFail($id);
        Gate::authorize('update', $file->notulensiRapat);

        // Delete from storage
        Storage::disk('public')->delete($file->path());

        // Delete from database
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File rapat berhasil dihapus.']);
    }

    public function fileDokumentasi(string $id)
    {
        return $this->tampilkanBerkasRapat(FileDokumentasiRapat::findOrFail($id));
    }

    public function fileRapat(string $id)
    {
        return $this->tampilkanBerkasRapat(FileRapat::findOrFail($id));
    }

    private function tampilkanBerkasRapat(FileDokumentasiRapat|FileRapat $file): BinaryFileResponse
    {
        Gate::authorize('view', $file->notulensiRapat);

        return $this->tampilkanBerkas($file->path(), $file->nama_file);
    }

    private function simpanBerkas(Request $request, NotulensiRapat $notulensi): void
    {
        foreach (self::BERKAS as $input => [$folder, $model]) {
            foreach ($request->file($input, []) as $file) {
                $namaFile = time().'_'.uniqid().'_'.$file->getClientOriginalName();
                $file->storeAs($folder, $namaFile, 'public');

                $model::create([
                    'notulensi_rapat_id' => $notulensi->id,
                    'nama_file' => $namaFile,
                    'ukuran_file' => $file->getSize(),
                ]);
            }
        }
    }
}
