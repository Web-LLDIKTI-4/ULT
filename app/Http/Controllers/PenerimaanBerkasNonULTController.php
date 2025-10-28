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

    public function updateStatusPenerimaanBerkasNonULT(Request $request, string $id)
    {
        try {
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

            // Check if AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status penerimaan berkas non-ULT berhasil diperbarui.',
                    'data' => [
                        'id' => $berkasNonULT->id,
                        'status_penerimaan_berkas' => $berkasNonULT->status_penerimaan_berkas,
                        'tanggal_diterima' => $berkasNonULT->tanggal_diterima 
                            ? \Carbon\Carbon::parse($berkasNonULT->tanggal_diterima)->translatedFormat('d F Y, H:i') 
                            : null,
                    ]
                ]);
            }

            return back()->with('success', 'Status penerimaan berkas non-ULT berhasil diperbarui.');

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui status: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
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
            'nama_penerima' => 'required|max:255',
            'tanggal_surat_masuk' => 'required|date',
            'tanda_tangan' => 'required',
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tujuan.required' => 'Tujuan wajib diisi.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'tanggal_surat_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        \App\Models\PenerimaanBerkasNonULT::create(
            array_merge(
                $request->only([
                    'nama_pengirim',
                    'tujuan',
                    'nama_penerima',
                    'tanggal_surat_masuk',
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
            'nama_penerima' => 'required|max:255',
            'tanggal_surat_masuk' => 'required|date',
            'tanda_tangan' => 'required',
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tujuan.required' => 'Tujuan wajib diisi.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'tanggal_surat_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        $berkasNonULT->update(
            $request->only([
                'nama_pengirim',
                'tujuan',
                'nama_penerima',
                'tanggal_surat_masuk',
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
