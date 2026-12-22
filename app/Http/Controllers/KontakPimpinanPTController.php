<?php

namespace App\Http\Controllers;

use App\Models\KontakPimpinanPT;
use App\Models\PergururanTinggi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class KontakPimpinanPTController extends Controller
{
    public function index()
    {
        return view('kontak-pimpinan-pt.index');
    }

    public function getData () {
        $kontakPimpinanPT = KontakPimpinanPT::with('perguruanTinggi')
            ->join('perguruan_tinggi', 'kontak_pimpinan_pt.perguruantinggiid', '=', 'perguruan_tinggi.id')
            ->select('kontak_pimpinan_pt.*', 'perguruan_tinggi.nama_pt')
            ->orderBy('perguruan_tinggi.nama_pt', 'asc');
        return datatables()->of($kontakPimpinanPT)
            ->addIndexColumn()
            ->addColumn('nama_pt', function ($row) {
                return $row->perguruanTinggi->nama_pt ?? '-';
            })
            ->addColumn('nama_pimpinan', function ($row) {
                return $row->nama_pimpinan ?? '-';
            })
            ->addColumn('kontak', function ($row) {
                return $row->kontak ? '<a href="https://wa.me/' . $row->kontak . '" target="_blank" class="text-decoration-underline text-info">' . $row->kontak . '</a>' : '-';
            })
            ->addColumn('kontak_humas_pic', function ($row) {
                return $row->kontak_humas_pic ? '<a href="https://wa.me/' . $row->kontak_humas_pic . '" target="_blank" class="text-decoration-underline text-info">' . $row->kontak_humas_pic . '</a>' : '-';
            })
            ->addColumn('sudah_di_group', function ($row) {
                if ($row->sudah_di_group == 'Sudah') {
                    return '<span class="badge bg-success">'. $row->sudah_di_group .'</span>';
                } else {
                    return '<span class="badge bg-danger">'. $row->sudah_di_group .'</span>';
                }
            })
            ->addColumn('status_update', function ($row) {
                return $row->status_update ?? '-';
            })
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'kontak-pimpinan-pt',
                    'accessName' => 'manage-kontak-pimpinan-pt',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->filterColumn('nama_pt', function($query, $keyword) {
                $query->whereHas('perguruanTinggi', function($q) use ($keyword) {
                    $q->where('nama_pt', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['kontak', 'kontak_humas_pic', 'sudah_di_group', 'action'])
            ->make(true);
    }

    public function create () {
        $pt = PergururanTinggi::orderBy('nama_pt')->get();
        return view('kontak-pimpinan-pt.create', compact('pt'));
    }

    public function store (Request $request) {
        $validatedData = $request->validate([
            'perguruantinggiid' => 'required|exists:perguruan_tinggi,id',
            'nama_pimpinan' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'kontak_humas_pic' => 'nullable|string|max:255',
            'sudah_di_group' => 'nullable|string|max:255',
            'status_update' => 'nullable|date',
        ], [
            'perguruantinggiid.required' => 'Perguruan Tinggi harus dipilih.',
            'perguruantinggiid.exists' => 'Perguruan Tinggi yang dipilih tidak valid.',
            'nama_pimpinan.string' => 'Nama Pimpinan harus berupa teks.',
            'nama_pimpinan.max' => 'Nama Pimpinan tidak boleh lebih dari 255 karakter.',
            'kontak.string' => 'Kontak harus berupa teks.',
            'kontak.max' => 'Kontak tidak boleh lebih dari 255 karakter.',
            'kontak_humas_pic.string' => 'Kontak Humas PIC harus berupa teks.',
            'kontak_humas_pic.max' => 'Kontak Humas PIC tidak boleh lebih dari 255 karakter.',
            'sudah_di_group.string' => 'Sudah di Group harus berupa teks.',
            'sudah_di_group.max' => 'Sudah di Group tidak boleh lebih dari 255 karakter.',
            'status_update.date' => 'Status Update harus berupa tanggal.',
            'status_update.max' => 'Status Update tidak boleh lebih dari 255 karakter.',
        ]);

        KontakPimpinanPT::create($validatedData);

        return redirect()->route('kontak-pimpinan-pt.index')->with('success', 'Kontak Pimpinan PT berhasil ditambahkan.');
    }

    public function edit (String $id) {
        $kontakPimpinanPT = KontakPimpinanPT::findOrFail($id);
        $pt = PergururanTinggi::orderBy('nama_pt')->get();
        return view('kontak-pimpinan-pt.edit', compact('kontakPimpinanPT', 'pt'));
    }

    public function update (Request $request, String $id) {
        $kontakPimpinanPT = KontakPimpinanPT::findOrFail($id);

        $validatedData = $request->validate([
            'perguruantinggiid' => 'required|exists:perguruan_tinggi,id',
            'nama_pimpinan' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'kontak_humas_pic' => 'nullable|string|max:255',
            'sudah_di_group' => 'nullable|string|max:255',
            'status_update' => 'nullable|date',
        ], [
            'perguruantinggiid.required' => 'Perguruan Tinggi harus dipilih.',
            'perguruantinggiid.exists' => 'Perguruan Tinggi yang dipilih tidak valid.',
            'nama_pimpinan.string' => 'Nama Pimpinan harus berupa teks.',
            'nama_pimpinan.max' => 'Nama Pimpinan tidak boleh lebih dari 255 karakter.',
            'kontak.string' => 'Kontak harus berupa teks.',
            'kontak.max' => 'Kontak tidak boleh lebih dari 255 karakter.',
            'kontak_humas_pic.string' => 'Kontak Humas PIC harus berupa teks.',
            'kontak_humas_pic.max' => 'Kontak Humas PIC tidak boleh lebih dari 255 karakter.',
            'sudah_di_group.string' => 'Sudah di Group harus berupa teks.',
            'sudah_di_group.max' => 'Sudah di Group tidak boleh lebih dari 255 karakter.',
            'status_update.date' => 'Status Update harus berupa tanggal.',
            'status_update.max' => 'Status Update tidak boleh lebih dari 255 karakter.',
        ]);

        $kontakPimpinanPT->update($validatedData);

        return redirect()->route('kontak-pimpinan-pt.index')->with('success', 'Kontak Pimpinan PT berhasil diperbarui.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ], [
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'File harus berformat Excel (xlsx, xls) atau CSV.'
        ]);

        try {
            $file = $request->file('file');
            $import = new \App\Imports\KontakPimpinanPTImport(auth()->id());
            
            \Log::info('Starting import for Kontak Pimpinan PT', [
                'file_name' => $file->getClientOriginalName(),
                'user_id' => auth()->id()
            ]);
            
            \App\Services\XlsxNormalizer::normalize($file);
            Excel::import($import, $file);
            
            // Check if any rows were imported
            if ($import->getImportedCount() === 0) {
                \Log::warning('No data imported', [
                    'errors' => $import->getErrors()
                ]);
                
                $errorMessage = 'Tidak ada data yang berhasil diimpor. Pastikan file Excel memiliki data dan sesuai format yang benar.';
                
                // Return JSON for AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }
                
                return redirect()->back()->with('error', $errorMessage);
            }
            
            \Log::info('Import successful', [
                'imported_count' => $import->getImportedCount()
            ]);
            
            // Adjust count - exclude header row
            $actualCount = $import->getImportedCount() - 1;
            
            $successMessage = "Data Kontak Pimpinan PT berhasil diimpor! Total: {$actualCount} baris data.";
            
            // Return JSON for AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'count' => $actualCount
                ], 200);
            }
            
            return redirect()->back()->with('success', $successMessage);
                
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            \Log::error('Import validation error', ['errors' => $e->failures()]);
            $failures = collect($e->failures())->map(function($failure) {
                return "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            })->implode("\n");
            
            $errorMessage = "Gagal validasi data:\n" . $failures;
            
            // Return JSON for AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }
            
            return redirect()->back()->with('error', $errorMessage);
        } catch (\Exception $e) {
            \Log::error('Import error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $errorMessage = 'Terjadi kesalahan saat import data: ' . $e->getMessage();
            
            // Return JSON for AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()->with('error', $errorMessage);
        }
    }

    public function destroy (String $id) {
        $kontakPimpinanPT = KontakPimpinanPT::findOrFail($id);
        $kontakPimpinanPT->delete();

        return redirect()->route('kontak-pimpinan-pt.index')->with('success', 'Berhasil menghapus data!');
    }
}
