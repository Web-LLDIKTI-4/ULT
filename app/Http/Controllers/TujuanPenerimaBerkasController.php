<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TujuanPenerimaBerkasController extends Controller
{
    public function index()
    {
        return view('tujuan-penerima-berkas.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $query = \App\Models\TujuanPenerimaBerkas::query()->orderByDesc('created_at');

        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($item) {
                return view('components.button-control-data', [
                    'item' => $item,
                    'prefixRoute' => 'tujuan-penerima-berkas',
                    'accessName' => 'manage-tujuan-penerima-berkas',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('tujuan-penerima-berkas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tujuan_penerima' => 'required|max:100|unique:tujuan_penerima_berkas,tujuan_penerima',
        ], [
            'tujuan_penerima.required' => 'Nama Tujuan Penerima Berkas wajib diisi.',
            'tujuan_penerima.max' => 'Nama Tujuan Penerima Berkas maksimal 100 karakter.',
            'tujuan_penerima.unique' => 'Nama Tujuan Penerima Berkas sudah ada.',
        ]);

        \App\Models\TujuanPenerimaBerkas::create([
            'tujuan_penerima' => $request->tujuan_penerima,
        ]);

        return redirect()->route('tujuan-penerima-berkas.index')->with('success', 'Tujuan Penerima Berkas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tujuanPenerimaBerkas = \App\Models\TujuanPenerimaBerkas::findOrFail($id);

        return view('tujuan-penerima-berkas.edit', compact('tujuanPenerimaBerkas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tujuan_penerima' => 'required|max:100|unique:tujuan_penerima_berkas,tujuan_penerima,'.$id,
        ], [
            'tujuan_penerima.required' => 'Nama Tujuan Penerima Berkas wajib diisi.',
            'tujuan_penerima.max' => 'Nama Tujuan Penerima Berkas maksimal 100 karakter.',
            'tujuan_penerima.unique' => 'Nama Tujuan Penerima Berkas sudah ada.',
        ]);

        $tujuanPenerimaBerkas = \App\Models\TujuanPenerimaBerkas::findOrFail($id);
        $tujuanPenerimaBerkas->update([
            'tujuan_penerima' => $request->tujuan_penerima,
        ]);

        return redirect()->route('tujuan-penerima-berkas.index')->with('success', 'Tujuan Penerima Berkas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $tujuanPenerimaBerkas = \App\Models\TujuanPenerimaBerkas::findOrFail($id);

            // Check related berkas ULT (petugas_penerima)
            if ($tujuanPenerimaBerkas->layanan_ult()->exists()) {
                return back()->with('error', 'Tujuan Penerima Berkas tidak dapat dihapus karena masih digunakan oleh data berkas ULT (petugas penerima).');
            }

            // Check related berkas ULT (namapenerimaid)
            if ($tujuanPenerimaBerkas->layanan_ult_penerima()->exists()) {
                return back()->with('error', 'Tujuan Penerima Berkas tidak dapat dihapus karena masih digunakan oleh data berkas ULT (nama penerima berkas).');
            }

            // Check related berkas non ULT
            if ($tujuanPenerimaBerkas->penerimaanBerkasNonULT()->exists()) {
                return back()->with('error', 'Tujuan Penerima Berkas tidak dapat dihapus karena masih digunakan oleh data berkas non ULT.');
            }

            $tujuanPenerimaBerkas->delete();

            return back()->with('success', 'Tujuan Penerima Berkas berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Tujuan Penerima Berkas tidak dapat dihapus karena masih memiliki data terkait.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus Tujuan Penerima Berkas.');
        }
    }
}
