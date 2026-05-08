<?php

namespace App\Http\Controllers;

use App\Models\NamaPenerimaBerkas;

use Illuminate\Http\Request;

class NamaPenerimaBerkasController extends Controller
{
    public function index()
    {
        return view('nama-penerima-berkas.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = NamaPenerimaBerkas::query()->orderBy('nama_penerima');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'nama-penerima-berkas',
                    'accessName' => 'manage-nama-penerima-berkas',
                    'useDataAttribute' => true
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('nama-penerima-berkas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|max:100|unique:nama_penerima_berkas,nama_penerima',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max' => 'Nama penerima maksimal 100 karakter.',
            'nama_penerima.unique' => 'Nama penerima sudah ada.',
        ]);

        NamaPenerimaBerkas::create([
            'nama_penerima' => $request->nama_penerima,
        ]);

        auth()->user()->logPengguna($request, 'Tambah Nama Penerima Berkas', 'Menambahkan nama penerima berkas dengan nama: '.$request->nama_penerima);

        return redirect()->route('nama-penerima-berkas.index')->with('success', 'Nama penerima berkas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $namaPenerimaBerkas = NamaPenerimaBerkas::findOrFail($id);
        return view('nama-penerima-berkas.edit', compact('namaPenerimaBerkas'));
    }

    public function update($id, Request $request)
    {
        $namaPenerimaBerkas = NamaPenerimaBerkas::findOrFail($id);

        $request->validate([
            'nama_penerima' => 'required|max:100|unique:nama_penerima_berkas,nama_penerima,'.$id,
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max' => 'Nama penerima maksimal 100 karakter.',
            'nama_penerima.unique' => 'Nama penerima sudah ada.',
        ]);

        $namaPenerimaBerkas->update([
            'nama_penerima' => $request->nama_penerima,
        ]);
        auth()->user()->logPengguna($request, 'Update Nama Penerima Berkas', 'Memperbarui nama penerima berkas dengan nama: '.$request->nama_penerima);
        return redirect()->route('nama-penerima-berkas.index')->with('success', 'Nama penerima berkas berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $namaPenerimaBerkas = NamaPenerimaBerkas::findOrFail($id);

            // Check related berkas non ULT
            if ($namaPenerimaBerkas->penerimaanBerkasNonULT()->exists()) {
                auth()->user()->logPengguna($request, 'Gagal Hapus Nama Penerima Berkas', 'Gagal menghapus nama penerima berkas dengan nama: '.$namaPenerimaBerkas->nama_penerima.' karena masih digunakan oleh data berkas non ULT.');
                return back()->with('error', 'Nama Penerima Berkas tidak dapat dihapus karena masih digunakan oleh data berkas non ULT.');
            }

            $namaPenerimaBerkas->delete();
            auth()->user()->logPengguna($request, 'Hapus Nama Penerima Berkas', 'Menghapus nama penerima berkas dengan nama: '.$namaPenerimaBerkas->nama_penerima);
            return back()->with('success', 'Nama Penerima Berkas berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Nama Penerima Berkas', 'Gagal menghapus nama penerima berkas dengan nama: '.$namaPenerimaBerkas->nama_penerima.' karena masih memiliki data terkait.');
            return back()->with('error', 'Nama Penerima Berkas tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            auth()->user()->logPengguna($request, 'Gagal Hapus Nama Penerima Berkas', 'Gagal menghapus nama penerima berkas dengan nama: '.$namaPenerimaBerkas->nama_penerima.' karena terjadi kesalahan.');
            return back()->with('error', 'Terjadi kesalahan saat menghapus Nama Penerima Berkas.');
        }
    }
}
