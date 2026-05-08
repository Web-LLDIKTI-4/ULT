<?php

namespace App\Http\Controllers;

use App\Models\StatusPengaduan;

use Illuminate\Http\Request;

class StatusPengaduanController extends Controller
{
    public function index(Request $request)
    {
        return view('status-pengaduan.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = StatusPengaduan::query()->orderBy('nama_status_pengaduan');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'status-pengaduan',
                    'accessName' => 'manage-status-pengaduan',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('status-pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_status_pengaduan' => 'required|max:255|unique:status_pengaduan,nama_status_pengaduan',
        ], [
            'nama_status_pengaduan.required' => 'Nama status Pengaduan harus diisi.',
            'nama_status_pengaduan.max' => 'Nama status Pengaduan tidak boleh lebih dari 255 karakter.',
            'nama_status_pengaduan.unique' => 'Nama status Pengaduan sudah ada.',
        ]);

        StatusPengaduan::create($validated);

        auth()->user()->logPengguna($request, 'Tambah Status Pengaduan', 'Menambahkan status pengaduan dengan nama: '.$request->nama_status_pengaduan);

        return back()->with('success', 'Status Pengaduan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $status_pengaduan = StatusPengaduan::findOrFail($id);
        return view('status-pengaduan.edit', compact('status_pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $status_pengaduan = StatusPengaduan::findOrFail($id);

        $validated = $request->validate([
            'nama_status_pengaduan' => 'required|max:255|unique:status_pengaduan,nama_status_pengaduan,'.$id,
        ], [
            'nama_status_pengaduan.required' => 'Nama status Pengaduan harus diisi.',
            'nama_status_pengaduan.max' => 'Nama status Pengaduan tidak boleh lebih dari 255 karakter.',
            'nama_status_pengaduan.unique' => 'Nama status Pengaduan sudah ada.',
        ]);

        $status_pengaduan->update($validated);
        auth()->user()->logPengguna($request, 'Update Status Pengaduan', 'Memperbarui status pengaduan dengan nama: '.$request->nama_status_pengaduan);

        return back()->with('success', 'Status Pengaduan berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $status_pengaduan = StatusPengaduan::findOrFail($id);

            // Check related layanan ULT
            if ($status_pengaduan->pengaduan()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Status Pengaduan', 'Gagal menghapus status pengaduan dengan nama: '.$status_pengaduan->nama_status_pengaduan.' karena masih digunakan oleh data pengaduan.');
                return redirect()->route('status-pengaduan.index')->with('error', 'Status Pengaduan tidak dapat dihapus karena masih digunakan oleh data layanan informasi.');
            }

            $status_pengaduan->delete();

            auth()->user()->logPengguna($request, 'Hapus Status Pengaduan', 'Menghapus status pengaduan dengan nama: '.$status_pengaduan->nama_status_pengaduan);

            return redirect()->route('status-pengaduan.index')->with('success', 'Status Pengaduan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Status Pengaduan', 'Gagal menghapus status pengaduan dengan nama: '.$status_pengaduan->nama_status_pengaduan.' karena masih memiliki data terkait.');
            return redirect()->route('status-pengaduan.index')->with('error', 'Status Pengaduan tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Status Pengaduan', 'Gagal menghapus status pengaduan dengan nama: '.$status_pengaduan->nama_status_pengaduan.' karena terjadi kesalahan.');
            return redirect()->route('status-pengaduan.index')->with('error', 'Terjadi kesalahan saat menghapus Status Pengaduan.');
        }
    }
}
