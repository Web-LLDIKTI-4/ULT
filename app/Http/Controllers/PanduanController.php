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
        $limit = request()->query('limit', 5);
        $query = request()->query('query');

        $panduan = Panduan::query()
            ->when($query, function($q) use ($query) {
                $q->where('judul', 'like', '%' . $query . '%')
                  ->orWhere('konten', 'like', '%' . $query . '%');
            })
            ->orderByDesc('created_at')
            ->paginate($limit);

        return view('panduan.index', compact('panduan'));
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

        Panduan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Panduan berhasil ditambahkan.');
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
        $panduan->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Panduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $panduan = Panduan::findOrFail($id);
        $panduan->delete();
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
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));

            $message = "Panduan berhasil diimpor. Total: {$import->getImportedCount()} baris.";

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'imported_count' => $import->getImportedCount(),
                ]);
            }

            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            \Log::error('Import panduan error: '.$e->getMessage());

            $errorMessage = $e->getMessage();
            $errors = [];
            
            if (strpos($errorMessage, "Terjadi kesalahan import:") === 0) {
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

            return back()->withInput()->with('errors', $errors)->with('error', 'Import gagal. Lihat detail error di bawah.');
        }
    }

    public function export(){
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PanduanExport, 'panduan.xlsx');
    }
}
