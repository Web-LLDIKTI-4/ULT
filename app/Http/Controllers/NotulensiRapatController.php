<?php

namespace App\Http\Controllers;

use App\Models\FileDokumentasiRapat;
use App\Models\FileRapat;
use App\Models\NotulensiRapat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NotulensiRapatController extends Controller
{
    public function index()
    {
        return view('notulensi-rapat.index');
    }

    public function getData(Request $request)
    {
        $query = \App\Models\NotulensiRapat::query();

        // Jika role_id bukan 1, filter berdasarkan user_id
        if (auth()->user()->roleid != 1) {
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
            'file_dokumentasi_list.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:10240',
            'file_rapat_list.*' => 'nullable|file|mimes:pdf|max:51200',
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
            'file_dokumentasi_list.*.max' => 'Ukuran file dokumentasi tidak boleh lebih dari 10MB.',
            'file_rapat_list.*.file' => 'Setiap file rapat harus berupa file yang valid.',
            'file_rapat_list.*.mimes' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.max' => 'Ukuran file rapat tidak boleh lebih dari 50MB.',
        ]);

        $notulensi = NotulensiRapat::create(['user_id' => auth()->id()] + $validated);

        // Handle multiple file dokumentasi
        if ($request->hasFile('file_dokumentasi_list')) {
            foreach ($request->file('file_dokumentasi_list') as $file) {
                if ($file->isValid()) {
                    $fileName = time().'_'.uniqid().'_'.$file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $file->storeAs('file_dokumentasi_rapat', $fileName, 'public');

                    FileDokumentasiRapat::create([
                        'notulensi_rapat_id' => $notulensi->id,
                        'nama_file' => $fileName,
                        'ukuran_file' => $fileSize,
                    ]);
                }
            }
        }

        // Handle multiple file rapat
        if ($request->hasFile('file_rapat_list')) {
            foreach ($request->file('file_rapat_list') as $file) {
                if ($file->isValid()) {
                    $fileName = time().'_'.uniqid().'_'.$file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $file->storeAs('file_rapat', $fileName, 'public');

                    FileRapat::create([
                        'notulensi_rapat_id' => $notulensi->id,
                        'nama_file' => $fileName,
                        'ukuran_file' => $fileSize,
                    ]);
                }
            }
        }

        return redirect()->route('notulensi-rapat.index')->with('success', 'Notulensi rapat berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $notulensi_rapat = NotulensiRapat::with(['fileDokumentasiRapat', 'fileRapat'])->findOrFail($id);

        return view('notulensi-rapat.show', compact('notulensi_rapat'));
    }

    public function edit(string $id)
    {
        $notulensi_rapat = NotulensiRapat::with(['fileDokumentasiRapat', 'fileRapat'])->findOrFail($id);

        return view('notulensi-rapat.edit', compact('notulensi_rapat'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_rapat' => 'required|max:255',
            'tanggal_rapat' => 'required|date',
            'nama_pemimpin_rapat' => 'required|max:255',
            'peserta_rapat' => 'required',
            'deskripsi' => 'nullable',
            'file_dokumentasi_list.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:10240',
            'file_rapat_list.*' => 'nullable|file|mimes:pdf|max:51200',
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
            'file_dokumentasi_list.*.max' => 'Ukuran file dokumentasi tidak boleh lebih dari 10MB.',
            'file_rapat_list.*.file' => 'Setiap file rapat harus berupa file yang valid.',
            'file_rapat_list.*.mimes' => 'Format file rapat harus berupa pdf.',
            'file_rapat_list.*.max' => 'Ukuran file rapat tidak boleh lebih dari 50MB.',
        ]);

        $notulensi_rapat = NotulensiRapat::findOrFail($id);
        $notulensi_rapat->update($validated);

        // Handle multiple file dokumentasi baru
        if ($request->hasFile('file_dokumentasi_list')) {
            foreach ($request->file('file_dokumentasi_list') as $file) {
                if ($file->isValid()) {
                    $fileName = time().'_'.$file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $file->storeAs('file_dokumentasi_rapat', $fileName, 'public');

                    FileDokumentasiRapat::create([
                        'notulensi_rapat_id' => $notulensi_rapat->id,
                        'nama_file' => $fileName,
                        'ukuran_file' => $fileSize,
                    ]);
                }
            }
        }

        // Handle multiple file rapat baru
        if ($request->hasFile('file_rapat_list')) {
            foreach ($request->file('file_rapat_list') as $file) {
                if ($file->isValid()) {
                    $fileName = time().'_'.$file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $file->storeAs('file_rapat', $fileName, 'public');

                    FileRapat::create([
                        'notulensi_rapat_id' => $notulensi_rapat->id,
                        'nama_file' => $fileName,
                        'ukuran_file' => $fileSize,
                    ]);
                }
            }
        }

        return redirect()->route('notulensi-rapat.index')->with('success', 'Notulensi rapat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $notulensi_rapat = NotulensiRapat::findOrFail($id);

        // Delete all related files from storage
        foreach ($notulensi_rapat->fileDokumentasiRapat as $file) {
            Storage::disk('public')->delete('file_dokumentasi_rapat/'.$file->nama_file);
        }
        foreach ($notulensi_rapat->fileRapat as $file) {
            Storage::disk('public')->delete('file_rapat/'.$file->nama_file);
        }

        $notulensi_rapat->delete();

        return back()->with('success', 'Notulensi rapat berhasil dihapus.');
    }

    public function deleteFileDokumentasi(string $id)
    {
        $file = FileDokumentasiRapat::findOrFail($id);

        // Delete from storage
        Storage::disk('public')->delete('file_dokumentasi_rapat/'.$file->nama_file);

        // Delete from database
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File dokumentasi berhasil dihapus.']);
    }

    public function deleteFileRapat(string $id)
    {
        $file = FileRapat::findOrFail($id);

        // Delete from storage
        Storage::disk('public')->delete('file_rapat/'.$file->nama_file);

        // Delete from database
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File rapat berhasil dihapus.']);
    }
}
