<?php

namespace App\Http\Controllers;

use App\Models\KategoriInformasi;

use Illuminate\Http\Request;

class KategoriInformasiController extends Controller
{
    public function index()
    {
        return view('kategori-informasi.index');
    }

    public function getData()
    {
        $query = KategoriInformasi::query()->orderBy('nama_kategori_informasi');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'kategori-informasi',
                    'accessName' => 'manage-kategori-informasi',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('kategori-informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_informasi' => 'required|max:100|unique:kategori_informasi,nama_kategori_informasi',
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 100 karakter.',
            'nama_kategori_informasi.unique' => 'Nama Kategori Informasi sudah ada.',
        ]);

        KategoriInformasi::create([
            'nama_kategori_informasi' => $request->nama_kategori_informasi,
        ]);

        auth()->user()->logPengguna($request, 'Tambah Kategori Informasi', 'Menambahkan kategori informasi dengan nama: '.$request->nama_kategori_informasi);
        return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori_informasi = KategoriInformasi::findOrFail($id);

        return view('kategori-informasi.edit', compact('kategori_informasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori_informasi' => 'required|max:100|unique:kategori_informasi,nama_kategori_informasi,'.$id,
        ], [
            'nama_kategori_informasi.required' => 'Nama Kategori Informasi wajib diisi.',
            'nama_kategori_informasi.max' => 'Nama Kategori Informasi maksimal 100 karakter.',
        ]);

        $kategori_informasi = KategoriInformasi::findOrFail($id);
        $kategori_informasi->update([
            'nama_kategori_informasi' => $request->nama_kategori_informasi,
        ]);
        auth()->user()->logPengguna($request, 'Memperbarui Kategori Informasi', 'Memperbarui kategori informasi dengan nama: '.$request->nama_kategori_informasi);
        return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $kategori_informasi = KategoriInformasi::findOrFail($id);

            // Check if kategori informasi is being used by pengaduan
            if ($kategori_informasi->buku_register()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Informasi', 'Gagal menghapus kategori informasi dengan nama: '.$kategori_informasi->nama_kategori_informasi.' karena masih digunakan oleh data buku register pelayanan publik.');
                return back()->with('error', 'Kategori informasi tidak dapat dihapus karena masih digunakan oleh data buku register pelayanan publik.');
            }

            auth()->user()->logPengguna($request, 'Hapus Kategori Informasi', 'Menghapus kategori informasi dengan nama: '.$kategori_informasi->nama_kategori_informasi);
            $kategori_informasi->delete();

            return redirect()->route('kategori-informasi.index')->with('success', 'Kategori Informasi berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Informasi', 'Gagal menghapus kategori informasi dengan nama: '.$kategori_informasi->nama_kategori_informasi.' karena masih memiliki data terkait.');
            return redirect()->route('kategori-informasi.index')->with('error', 'Kategori Informasi tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Kategori Informasi', 'Gagal menghapus kategori informasi dengan nama: '.$kategori_informasi->nama_kategori_informasi.' karena terjadi kesalahan.');
            return redirect()->route('kategori-informasi.index')->with('error', 'Terjadi kesalahan saat menghapus Kategori Informasi.');
        }
    }
}
