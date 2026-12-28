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

        return datatables()->eloquent(Faq::query()->select(['id', 'pertanyaan', 'jawaban', 'gambar'])->latest('id'))
            ->addIndexColumn()
            ->addColumn('action', fn (Faq $faq) => view('faq.partials.action-manage', compact('faq'))->render())
            ->removeColumn('jawaban', 'gambar')
            ->rawColumns(['action'])
            ->make(true);
    }

    /** Isi dropdown FAQ di topbar */
    public function daftar()
    {
        Gate::authorize('viewAny', Faq::class);

        return view('faq.partials.daftar', ['faq' => Faq::latest('id')->get()]);
    }

    public function gambar(Faq $faq)
    {
        Gate::authorize('viewAny', Faq::class);
        abort_unless($faq->gambar, 404);

        return $this->tampilkanBerkas($faq->gambar, basename($faq->gambar), 'local');
    }

    public function create()
    {
        Gate::authorize('create', Faq::class);

        return view('faq.form', ['faq' => new Faq]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Faq::class);

        $data = $this->validated($request);
        $data['gambar'] = $request->file('gambar')?->store('faq', 'local');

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
        $gambarLama = $faq->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('faq', 'local');
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
        } else {
            $data['gambar'] = $gambarLama;
        }

        $faq->update($data);

        if ($gambarLama && $gambarLama !== $faq->gambar) {
            Storage::disk('local')->delete($gambarLama);
        }

        auth()->user()->logPengguna($request, 'Update FAQ', 'Memperbarui FAQ: '.$faq->pertanyaan);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, Faq $faq)
    {
        Gate::authorize('delete', $faq);

        $faq->delete();
        if ($faq->gambar) {
            Storage::disk('local')->delete($faq->gambar);
        }

        auth()->user()->logPengguna($request, 'Hapus FAQ', 'Menghapus FAQ: '.$faq->pertanyaan);

        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    private function validated(Request $request, ?Faq $faq = null): array
    {
        // Jawaban boleh kosong selama masih ada gambar (baru atau yang lama)
        $adaGambar = $request->hasFile('gambar')
            || ($faq?->gambar && ! $request->boolean('hapus_gambar'));

        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => [$adaGambar ? 'nullable' : 'required', 'string', 'max:10000'],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'pertanyaan.required' => 'Pertanyaan harus diisi.',
            'pertanyaan.max' => 'Pertanyaan tidak boleh lebih dari 255 karakter.',
            'jawaban.required' => 'Isi jawaban teks atau unggah gambar, minimal salah satu.',
            'jawaban.max' => 'Jawaban tidak boleh lebih dari 10.000 karakter.',
            'gambar.uploaded' => 'Gambar gagal diunggah, ukuran maksimal 2MB.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        return $request->only('pertanyaan', 'jawaban');
    }
}
