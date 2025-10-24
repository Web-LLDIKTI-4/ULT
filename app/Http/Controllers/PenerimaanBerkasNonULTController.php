<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerimaanBerkasNonULTController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult')) {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('user')->get();
        } else {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('user')->where('userid', auth()->user()->id)->get();
        }

        return view('penerimaan-berkas-non-ult.index', compact('berkasNonULT'));
    }

    public function updateStatusPenerimaanBerkasNonULT(string $id)
    {
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);

        if ($berkasNonULT->status_penerimaan_berkas === 'Belum Diterima') {
            $berkasNonULT->update([
                'status_penerimaan_berkas' => 'Sudah Diterima',
                'tanggal_diterima' => now('Asia/Jakarta'),
            ]);
        } else {
            $berkasNonULT->update([
                'status_penerimaan_berkas' => 'Belum Diterima',
                'tanggal_diterima' => null,
            ]);
        }

        return back()->with('success', 'Status penerimaan berkas non-ULT berhasil diperbarui.');
    }

    public function show(string $id)
    {
        if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult')) {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);
        } else {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::where('userid', auth()->user()->id)->findOrFail($id);
        }

        return view('penerimaan-berkas-non-ult.show', compact('berkasNonULT'));
    }

    public function create()
    {
        return view('penerimaan-berkas-non-ult.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengirim' => 'required|max:255',
            'tujuan' => 'required|max:255',
            'tanda_tangan' => 'required',
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tujuan.required' => 'Tujuan wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        \App\Models\PenerimaanBerkasNonULT::create(
            array_merge(
                $request->only([
                    'nama_pengirim',
                    'tujuan',
                    'tanda_tangan',
                ]),
                [
                    'userid' => auth()->user()->id,
                ]
            )
        );

        return redirect()->route('penerimaan-berkas-non-ult.index')->with('success', 'Data penerimaan berkas non-ULT berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::where('userid', auth()->user()->id)->findOrFail($id);

        return view('penerimaan-berkas-non-ult.edit', compact('berkasNonULT'));
    }

    public function update(string $id, Request $request)
    {
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);

        $request->validate([
            'nama_pengirim' => 'required|max:255',
            'tujuan' => 'required|max:255',
            'tanda_tangan' => 'required',
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tujuan.required' => 'Tujuan wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        $berkasNonULT->update(
            $request->only([
                'nama_pengirim',
                'tujuan',
                'tanda_tangan',
            ])
        );

        return redirect()->route('penerimaan-berkas-non-ult.index')->with('success', 'Data penerimaan berkas non-ULT berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);
        $berkasNonULT->delete();

        return back()->with('success', 'Data penerimaan berkas non-ULT berhasil dihapus.');
    }
}
