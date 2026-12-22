<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RekapitulasiAudiensiController extends Controller
{
    public function index()
    {
        return view('rekapitulasi-audiensi.index');
    }

    public function getData()
    {
        if (in_array(auth()->user()->roleid, [1])) {
            $query = \App\Models\RekapitulasiAudiensi::with('user')->orderBy('created_at', 'desc');
        } else {
            $query = auth()->user()->rekap_audiensi()->with('user')->orderBy('created_at', 'desc');
        }

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('user_name', function ($rekap) {
                return $rekap->user->name ?? 'N/A';
            })
            ->addColumn('formatted_date', function ($rekap) {
                return \Carbon\Carbon::parse($rekap->tanggal_audiensi)->translatedFormat('d F Y');
            })
            ->addColumn('action', function ($rekap) {
                return view('components.button-control-data', [
                    'item' => $rekap,
                    'prefixRoute' => 'rekapitulasi-audiensi',
                    'accessName' => 'manage-rekapitulasi-audiensi',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::with('user')->findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('rekapitulasi-audiensi.index')->with('error', 'Anda tidak memiliki izin untuk melihat data ini.');
        }

        return view('rekapitulasi-audiensi.show', compact('rekap'));
    }

    public function createRekapAudiensi()
    {
        return view('rekapitulasi-audiensi.create');
    }

    public function storeRekapAudiensi(Request $request)
    {
        $request->validate([
            'nama_tamu' => 'required|string|max:255',
            'asal_tamu' => 'required|string|max:255',
            'kontak' => 'required|string|max:100',
            'perihal' => 'nullable|string|max:255',
            'tanggal_audiensi' => 'required|date',
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'nama_tamu.string' => 'Nama tamu harus berupa teks.',
            'nama_tamu.max' => 'Nama tamu tidak boleh lebih dari 255 karakter.',
            'asal_tamu.required' => 'Asal tamu wajib diisi.',
            'asal_tamu.string' => 'Asal tamu harus berupa teks.',
            'asal_tamu.max' => 'Asal tamu tidak boleh lebih dari 255 karakter.',
            'kontak.required' => 'Kontak tamu wajib diisi.',
            'kontak.string' => 'Kontak tamu harus berupa teks.',
            'kontak.max' => 'Kontak tamu tidak boleh lebih dari 100 karakter.',
            'perihal.string' => 'Perihal harus berupa teks.',
            'perihal.max' => 'Perihal tidak boleh lebih dari 255 karakter.',
            'tanggal_audiensi.required' => 'Tanggal Audiensi wajib diisi.',
            'tanggal_audiensi.date' => 'Format Tanggal Audiensi tidak valid.',
        ]);

        $data = $request->only([
            'nama_tamu',
            'asal_tamu',
            'kontak',
            'tanggal_audiensi',
            'perihal',
            'catatan',
        ]);

        $data['userid'] = auth()->id();

        \App\Models\RekapitulasiAudiensi::create($data);

        return redirect()->route('rekapitulasi-audiensi.index')->with('success', 'Data audiensi berhasil ditambahkan.');
    }

    public function editRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('rekapitulasi-audiensi.index')->with('error', 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        return view('rekapitulasi-audiensi.edit', compact('rekap'));
    }

    public function updateRekapAudiensi(Request $request, $id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('rekapitulasi-audiensi.index')->with('error', 'Anda tidak memiliki izin untuk mengedit data ini.');
        }

        $request->validate([
            'nama_tamu' => 'required|string|max:255',
            'asal_tamu' => 'required|string|max:255',
            'kontak' => 'required|string|max:100',
            'perihal' => 'nullable|string|max:255',
            'tanggal_audiensi' => 'required|date',
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'nama_tamu.string' => 'Nama tamu harus berupa teks.',
            'nama_tamu.max' => 'Nama tamu tidak boleh lebih dari 255 karakter.',
            'asal_tamu.required' => 'Asal tamu wajib diisi.',
            'asal_tamu.string' => 'Asal tamu harus berupa teks.',
            'asal_tamu.max' => 'Asal tamu tidak boleh lebih dari 255 karakter.',
            'kontak.required' => 'Kontak tamu wajib diisi.',
            'kontak.string' => 'Kontak tamu harus berupa teks.',
            'kontak.max' => 'Kontak tamu tidak boleh lebih dari 100 karakter.',
            'perihal.string' => 'Perihal harus berupa teks.',
            'perihal.max' => 'Perihal tidak boleh lebih dari 255 karakter.',
            'tanggal_audiensi.required' => 'Tanggal Audiensi wajib diisi.',
            'tanggal_audiensi.date' => 'Format Tanggal Audiensi tidak valid.',
        ]);

        $data = $request->only([
            'nama_tamu',
            'asal_tamu',
            'kontak',
            'tanggal_audiensi',
            'perihal',
            'catatan',
        ]);

        $rekap->update($data);

        return redirect()->route('rekapitulasi-audiensi.index')->with('success', 'Data audiensi berhasil diperbarui.');
    }

    public function destroyRekapAudiensi($id)
    {
        $rekap = \App\Models\RekapitulasiAudiensi::findOrFail($id);
        if (auth()->user()->roleid !== 1 && $rekap->userid !== auth()->id()) {
            return redirect()->route('rekapitulasi-audiensi.index')->with('error', 'Anda tidak memiliki izin untuk menghapus data ini.');
        }

        $rekap->delete();

        return redirect()->route('rekapitulasi-audiensi.index')->with('success', 'Data audiensi berhasil dihapus.');
    }

    public function importRekapAudiensi(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx|max:2048',
        ], [
            'file.required' => 'File wajib diunggah.',
            'file.mimes' => 'Format file harus berupa xlsx.',
            'file.max' => 'Ukuran file maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        try {
            $import = new \App\Imports\RekapitulasiAudiensiImport(auth()->id());
            \App\Services\XlsxNormalizer::normalize($request->file('file'));
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('file'));

            $rekap = \App\Models\RekapitulasiAudiensi::with('user')->get();

            return response()->json([
                'success' => true,
                'message' => "Data audiensi berhasil diimpor. Total: {$import->getImportedCount()} baris.",
                'imported_count' => $import->getImportedCount(),
                'rekap' => $rekap,
            ]);
        } catch (\Exception $e) {
            \Log::error('Import rekapitulasi audiensi error: '.$e->getMessage());

            $errorMessage = $e->getMessage();
            $errors = [];

            if (strpos($errorMessage, 'Terjadi kesalahan import:') === 0) {
                $lines = explode("\n", $errorMessage);
                array_shift($lines);
                $errors = array_filter($lines);
            } else {
                $errors = [$errorMessage];
            }

            return response()->json([
                'success' => false,
                'message' => 'Import gagal',
                'errors' => $errors,
            ], 422);
        }
    }

    public function exportRekapAudiensi(Request $request)
    {
        $filters = $request->only(['query', 'ids']);

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\RekapitulasiAudiensiExport($filters), 'audiensi_'.date('d-m-Y-His').'.xlsx');
    }
}
