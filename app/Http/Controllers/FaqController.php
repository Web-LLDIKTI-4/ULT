<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MenampilkanBerkas;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class FaqController extends Controller
{
    use MenampilkanBerkas;

    public function index()
    {
        Gate::authorize('viewAny', Faq::class);

        return view('faq.index');
    }

    public function getData()
    {
        Gate::authorize('viewAny', Faq::class);

        return datatables()->eloquent(Faq::query()->select(['id', 'pertanyaan', 'jawaban', 'nama_file', 'path_file'])->latest('id'))
            ->addIndexColumn()
            ->addColumn('action', fn (Faq $faq) => view('faq.partials.action-manage', compact('faq'))->render())
            ->removeColumn('jawaban', 'nama_file', 'path_file')
            ->rawColumns(['action'])
            ->make(true);
    }

    /** Isi dropdown FAQ di topbar */
    public function daftar()
    {
        Gate::authorize('viewAny', Faq::class);

        return view('faq.partials.daftar', ['faq' => Faq::latest('id')->get()]);
    }

    public function file(Faq $faq)
    {
        Gate::authorize('viewAny', Faq::class);
        abort_unless($faq->path_file, 404);

        return $this->tampilkanBerkas($faq->path_file, $faq->nama_file ?? basename($faq->path_file), 'local');
    }

    public function create()
    {
        Gate::authorize('create', Faq::class);

        return view('faq.form', ['faq' => new Faq]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Faq::class);

        $data = $this->validated($request) + $this->simpanFile($request);

        Faq::create($data);

        auth()->user()->logPengguna($request, 'Tambah FAQ', 'Menambahkan FAQ: '.$data['pertanyaan']);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        Gate::authorize('update', $faq);

        return view('faq.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        Gate::authorize('update', $faq);

        $data = $this->validated($request, $faq);
        $fileLama = $faq->path_file;
        $file = $this->simpanFile($request);

        if (! $file && $request->boolean('hapus_file')) {
            $file = ['nama_file' => null, 'path_file' => null];
        }

        $faq->update($data + $file);

        if ($fileLama && $fileLama !== $faq->path_file) {
            Storage::disk('local')->delete($fileLama);
        }

        auth()->user()->logPengguna($request, 'Update FAQ', 'Memperbarui FAQ: '.$faq->pertanyaan);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, Faq $faq)
    {
        Gate::authorize('delete', $faq);

        $faq->delete();
        if ($faq->path_file) {
            Storage::disk('local')->delete($faq->path_file);
        }

        auth()->user()->logPengguna($request, 'Hapus FAQ', 'Menghapus FAQ: '.$faq->pertanyaan);

        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    private function simpanFile(Request $request): array
    {
        $file = $request->file('file');

        return $file ? [
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $file->store('faq', 'local'),
        ] : [];
    }

    private function validated(Request $request, ?Faq $faq = null): array
    {
        // Jawaban boleh kosong selama masih ada dokumen (baru atau yang lama)
        $adaFile = $request->hasFile('file')
            || ($faq?->path_file && ! $request->boolean('hapus_file'));

        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => [$adaFile ? 'nullable' : 'required', 'string', 'max:10000'],
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp|max:10240',
        ], [
            'pertanyaan.required' => 'Pertanyaan harus diisi.',
            'pertanyaan.max' => 'Pertanyaan tidak boleh lebih dari 255 karakter.',
            'jawaban.required' => 'Isi jawaban teks atau unggah dokumen, minimal salah satu.',
            'jawaban.max' => 'Jawaban tidak boleh lebih dari 10.000 karakter.',
            'file.uploaded' => 'Dokumen gagal diunggah, ukuran maksimal 10MB.',
            'file.mimes' => 'Dokumen harus berformat pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png, atau webp.',
            'file.max' => 'Ukuran dokumen maksimal 10MB.',
        ]);

        return $request->only('pertanyaan', 'jawaban');
    }
}
