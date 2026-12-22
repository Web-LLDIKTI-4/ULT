<?php

namespace App\Http\Controllers;

use App\Models\Panduan;
use Illuminate\Http\Request;

class PanduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('panduan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = Panduan::query()->orderByDesc('created_at');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($panduan) {
                if (auth()->user()->roleid != 1) {
                    return '<a href="' . route('panduan.show', $panduan->id) . '" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="Lihat Detail Panduan"><i class="ti ti-eye"></i></a>';
                } else {
                    return view('components.button-control-data', [
                        'item' => $panduan,
                        'prefixRoute' => 'panduan',
                        'accessName' => 'manage-panduan',
                        'useDataAttribute' => true
                    ])->render();
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('panduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:100',
            'deskripsi' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi.',
            'judul.max' => 'Judul tidak boleh lebih dari 100 karakter.',
            'deskripsi.required' => 'Deskripsi panduan harus diisi.',
        ]);

        $originalName = null;

        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'max:51200|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png,mp4',
            ], [
                'file.max' => 'File tidak boleh lebih dari 50MB.',
                'file.mimes' => 'File harus berupa file dengan ekstensi: pdf, doc, docx, ppt, pptx, jpg, jpeg, png, mp4.',
            ]);

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $file->storeAs('dokumen-panduan', $originalName, 'public');
        }

        Panduan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'nama_file' => $originalName,
        ]);

        auth()->user()->logPengguna($request, 'Tambah Panduan', 'Menambahkan panduan dengan judul: '.$request->judul);

        return redirect()->route('panduan.index')->with('success', 'Panduan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $panduan = Panduan::findOrFail($id);

        return view('panduan.show', compact('panduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $panduan = Panduan::findOrFail($id);

        return view('panduan.edit', compact('panduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|max:100',
            'deskripsi' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi.',
            'judul.max' => 'Judul tidak boleh lebih dari 100 karakter.',
            'deskripsi.required' => 'Deskripsi panduan harus diisi.',
        ]);

        $panduan = Panduan::findOrFail($id);

        $dataToUpdate = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Handle file upload baru
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'max:51200|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png,mp4',
            ], [
                'file.max' => 'File tidak boleh lebih dari 50MB.',
                'file.mimes' => 'File harus berupa file dengan ekstensi: pdf, doc, docx, ppt, pptx, jpg, jpeg, png, mp4.',
            ]);

            // Hapus file lama jika ada
            if ($panduan->nama_file) {
                $oldFilePath = storage_path('app/public/dokumen-panduan/'.$panduan->nama_file);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            // Upload file baru
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $file->storeAs('dokumen-panduan', $originalName, 'public');
            $dataToUpdate['nama_file'] = $originalName;
        }
        // Handle checkbox hapus file
        elseif ($request->has('hapus_file') && $request->hapus_file == '1') {
            // Hapus file dari storage
            if ($panduan->nama_file) {
                $filePath = storage_path('app/public/dokumen-panduan/'.$panduan->nama_file);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            $dataToUpdate['nama_file'] = null;
        }

        $panduan->update($dataToUpdate);

        auth()->user()->logPengguna($request, 'Memperbarui Panduan', 'Memperbarui panduan dengan judul: '.$request->judul);

        return redirect()->route('panduan.index')->with('success', 'Panduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $panduan = Panduan::findOrFail($id);

        // Hapus file dari storage jika ada
        if ($panduan->nama_file) {
            $filePath = storage_path('app/public/dokumen-panduan/'.$panduan->nama_file);
            if (file_exists($filePath)) {
                unlink($filePath);
                logger()->info('File panduan deleted: '.$panduan->nama_file);
            }
        }

        $panduan->delete();
        auth()->user()->logPengguna(request(), 'Hapus Panduan', 'Menghapus panduan dengan judul: '.$panduan->judul);

        return back()->with('success', 'Panduan berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $isAjax = $request->ajax() || $request->wantsJson();

        $validator = \Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx|max:2048',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes' => 'File harus berupa file Excel (xlsx).',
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

            return back()->withInput()->withErrors($validator);
        }

        try {
            $import = new \App\Imports\PanduanImport(auth()->id());
            \App\Services\XlsxNormalizer::normalize($request->file('file'));
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));

            $message = "Panduan berhasil diimpor. Total: {$import->getImportedCount()} baris.";

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported_count' => $import->getImportedCount(),
                ]);
            }

            auth()->user()->logPengguna($request, 'Import Panduan', 'Mengimpor panduan dari file Excel. Total panduan yang diimpor: '.$import->getImportedCount());
            return back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Import panduan error: '.$e->getMessage());

            $errorMessage = $e->getMessage();
            $errors = [];

            if (strpos($errorMessage, 'Terjadi kesalahan import:') === 0) {
                $lines = explode("\n", $errorMessage);
                array_shift($lines);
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
            
            auth()->user()->logPengguna($request, 'Gagal Import Panduan', 'Gagal mengimpor panduan karena: '.$errorMessage);
            return back()->withInput()->with('errors', $errors)->with('error', 'Import gagal. Lihat detail error di bawah.');
        }
    }

    public function export()
    {
        auth()->user()->logPengguna(request(), 'Export Panduan', 'Mengekspor data panduan ke Excel');
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PanduanExport, 'panduan.xlsx');
    }
}
