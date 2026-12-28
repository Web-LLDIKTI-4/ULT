<?php

namespace App\Http\Controllers;

use App\Models\StandarPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StandarPelayananController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', StandarPelayanan::class);

        return view('standar-pelayanan.index');
    }

    public function getData()
    {
        Gate::authorize('viewAny', StandarPelayanan::class);

        return datatables()->eloquent(StandarPelayanan::query()->orderBy('nama'))
            ->addIndexColumn()
            ->editColumn('deskripsi', fn ($item) => str($item->deskripsi ?? '-')->limit(100)->toString())
            ->editColumn('nama_file', fn ($item) => $item->nama_file ?? '-')
            ->addColumn('action', fn ($item) => view('standar-pelayanan.action', compact('item'))->render())
            ->removeColumn('path_file')
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        Gate::authorize('create', StandarPelayanan::class);

        return view('standar-pelayanan.form', ['item' => new StandarPelayanan]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', StandarPelayanan::class);

        $this->validateInput($request);

        $item = StandarPelayanan::create($request->only('nama', 'deskripsi') + $this->storeFile($request));

        auth()->user()->logPengguna($request, 'Tambah Standar Pelayanan Publik', 'Menambahkan standar pelayanan publik: '.$item->nama);

        return redirect()->route('standar-pelayanan.index')->with('success', 'Standar Pelayanan Publik berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $item = StandarPelayanan::findOrFail($id);
        Gate::authorize('update', $item);

        return view('standar-pelayanan.form', compact('item'));
    }

    public function update(Request $request, string $id)
    {
        $item = StandarPelayanan::findOrFail($id);
        Gate::authorize('update', $item);

        $this->validateInput($request, $item);

        $fileLama = $item->path_file;
        $file = $this->storeFile($request);

        if (! $file && $request->boolean('hapus_file')) {
            $file = ['nama_file' => null, 'path_file' => null];
        }

        $item->update($request->only('nama', 'deskripsi') + $file);

        if ($fileLama && $fileLama !== $item->path_file) {
            Storage::disk('local')->delete($fileLama);
        }

        auth()->user()->logPengguna($request, 'Update Standar Pelayanan Publik', 'Memperbarui standar pelayanan publik: '.$item->nama);

        return redirect()->route('standar-pelayanan.index')->with('success', 'Standar Pelayanan Publik berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $item = StandarPelayanan::findOrFail($id);
        Gate::authorize('delete', $item);

        if ($item->layanan_ult()->exists()) {
            return back()->with('error', 'Standar Pelayanan Publik tidak dapat dihapus karena masih digunakan oleh data layanan ULT.');
        }

        $item->delete();
        if ($item->path_file) {
            Storage::disk('local')->delete($item->path_file);
        }

        auth()->user()->logPengguna($request, 'Hapus Standar Pelayanan Publik', 'Menghapus standar pelayanan publik: '.$item->nama);

        return back()->with('success', 'Standar Pelayanan Publik berhasil dihapus.');
    }

    public function lihat(string $id)
    {
        $item = $this->findDokumen($id);
        abort_unless($item->jenisPratinjau(), 404);

        return Storage::disk('local')->response($item->path_file, $item->nama_file, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function unduh(string $id)
    {
        $item = $this->findDokumen($id);

        return Storage::disk('local')->download($item->path_file, $item->nama_file);
    }

    private function findDokumen(string $id): StandarPelayanan
    {
        $item = StandarPelayanan::findOrFail($id);
        Gate::authorize('view', $item);
        abort_unless($item->path_file && Storage::disk('local')->exists($item->path_file), 404, 'Dokumen tidak ditemukan.');

        return $item;
    }

    private function storeFile(Request $request): array
    {
        $file = $request->file('file');

        return $file ? [
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $file->store('dokumen-standar-pelayanan', 'local'),
        ] : [];
    }

    private function validateInput(Request $request, ?StandarPelayanan $item = null): void
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique(StandarPelayanan::class, 'nama')->ignore($item)],
            'deskripsi' => 'nullable|string|max:5000',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ], [
            'nama.required' => 'Nama Standar Pelayanan Publik harus diisi.',
            'nama.max' => 'Nama Standar Pelayanan Publik tidak boleh lebih dari 255 karakter.',
            'nama.unique' => 'Nama Standar Pelayanan Publik sudah ada.',
            'deskripsi.max' => 'Deskripsi tidak boleh lebih dari 5000 karakter.',
            'file.uploaded' => 'File gagal diunggah, ukuran maksimal 10MB.',
            'file.mimes' => 'File harus berformat pdf, doc, docx, jpg, jpeg, atau png.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ]);
    }
}
