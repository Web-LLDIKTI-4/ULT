<?php

namespace App\Http\Controllers;

use App\Exports\JadwalKegiatanPimpinanExport;
use App\Imports\JadwalKegiatanPimpinanImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class JadwalKegiatanPimpinanController extends Controller
{
    public function index()
    {
        return view('jadwal-kegiatan-pimpinan.index');
    }

    public function getData()
    {
        $query = \App\Models\JadwalKegiatanPimpinan::with('user')
            ->orderByDesc('created_at');

        if (auth()->user()->id != 1) {
            $query->where('userid', auth()->user()->id);
        }

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('tanggal_mulai_acara', function ($row) {
                return $row->tanggal_mulai_acara ? \Carbon\Carbon::parse($row->tanggal_mulai_acara)->translatedFormat('d F Y, H:i') . ' WIB' : '-';
            })
            ->addColumn('tanggal_selesai_acara', function ($row) {
                return $row->tanggal_selesai_acara ? \Carbon\Carbon::parse($row->tanggal_selesai_acara)->translatedFormat('d F Y, H:i') . ' WIB' : '-';
            })
            ->addColumn('keterangan', function ($row) {
                return $row->keterangan ?: '-';
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'jadwal-kegiatan-pimpinan',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-jadwal-kegiatan-pimpinan',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show(string $id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);

        return view('jadwal-kegiatan-pimpinan.show', compact('jadwal_kegiatan_pimpinan'));
    }

    public function create()
    {
        return view('jadwal-kegiatan-pimpinan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'tanggal_mulai_acara' => 'required',
            'tanggal_selesai_acara' => 'nullable',
            'tempat_kegiatan' => 'required',
        ], [
            'nama_kegiatan.required' => 'Nama Kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama Kegiatan maksimal 255 karakter.',
            'tanggal_mulai_acara.required' => 'Tanggal Mulai Acara wajib diisi.',
            'tempat_kegiatan.required' => 'Tempat Kegiatan wajib diisi.',
        ]);

        \App\Models\JadwalKegiatanPimpinan::create([
            'userid' => auth()->user()->id,
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_mulai_acara' => $request->tanggal_mulai_acara,
            'tanggal_selesai_acara' => $request->tanggal_selesai_acara,
            'tempat_kegiatan' => $request->tempat_kegiatan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);

        return view('jadwal-kegiatan-pimpinan.edit', compact('jadwal_kegiatan_pimpinan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'tanggal_mulai_acara' => 'required',
            'tanggal_selesai_acara' => 'nullable',
            'tempat_kegiatan' => 'required',
        ], [
            'nama_kegiatan.required' => 'Nama Kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama Kegiatan maksimal 255 karakter.',
            'tanggal_mulai_acara.required' => 'Tanggal Mulai Acara wajib diisi.',
            'tempat_kegiatan.required' => 'Tempat Kegiatan wajib diisi.',
        ]);

        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);
        $jadwal_kegiatan_pimpinan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_mulai_acara' => $request->tanggal_mulai_acara,
            'tanggal_selesai_acara' => $request->tanggal_selesai_acara,
            'tempat_kegiatan' => $request->tempat_kegiatan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal_kegiatan_pimpinan = \App\Models\JadwalKegiatanPimpinan::findOrFail($id);
        $jadwal_kegiatan_pimpinan->delete();

        return redirect()->route('jadwal-kegiatan-pimpinan.index')
            ->with('success', 'Jadwal Kegiatan Pimpinan berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $filters = $request->only(['query', 'ids']);

        return Excel::download(
            new JadwalKegiatanPimpinanExport(auth()->user(), $filters),
            'jadwal-kegiatan-pimpinan-'.date('Y-m-d-His').'.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ], [
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'File harus berformat Excel (.xlsx atau .xls).',
        ]);

        try {
            $import = new JadwalKegiatanPimpinanImport(auth()->id());
            \App\Services\XlsxNormalizer::normalize($request->file('file'));
            Excel::import($import, $request->file('file'));

            $importedCount = $import->getImportedCount();
            $message = "Berhasil mengimport {$importedCount} data.";

            return redirect()->route('jadwal-kegiatan-pimpinan.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('jadwal-kegiatan-pimpinan.index')
                ->with('error', 'Gagal mengimport data: '.$e->getMessage());
        }
    }
}
