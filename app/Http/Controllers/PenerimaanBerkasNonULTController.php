<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerimaanBerkasNonULTController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult')) {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('namaPenerimaBerkas', 'tujuanPenerimaBerkas')
                ->orderBy('created_at', 'desc')->get();
        } else {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('namaPenerimaBerkas', 'tujuanPenerimaBerkas')
                ->where('userid', auth()->user()->id)
                ->orderBy('created_at', 'desc')->get();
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
                    ],
                ]);
            }

            return back()->with('success', 'Status penerimaan berkas non-ULT berhasil diperbarui.');

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui status: '.$e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Gagal memperbarui status: '.$e->getMessage());
        }
    }

    public function updateSignPegawai (Request $request, string $id) {
        $request->validate([
            'tanda_tangan_pegawai' => 'required',
        ], [
            'tanda_tangan_pegawai.required' => 'Tanda tangan pegawai wajib diisi.',
        ]);

        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);
        $berkasNonULT->update([
            'tanda_tangan_pegawai' => $request->tanda_tangan_pegawai,
            'tanggal_diterima_pegawai' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pegawai berhasil menandatangani.');
    }

    public function show(string $id)
    {
        if (auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult')) {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('namaPenerimaBerkas', 'tujuanPenerimaBerkas')->findOrFail($id);
        } else {
            $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::with('namaPenerimaBerkas', 'tujuanPenerimaBerkas')->where('userid', auth()->user()->id)->findOrFail($id);
        }

        return view('penerimaan-berkas-non-ult.show', compact('berkasNonULT'));
    }

    public function create()
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::orderBy('nama_penerima')->get();
        $tujuanPenerimaBerkas = \App\Models\TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();

        return view('penerimaan-berkas-non-ult.create', compact('namaPenerimaBerkas', 'tujuanPenerimaBerkas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|exists:nama_penerima_berkas,id',
            'tujuan_penerima' => 'required|exists:tujuan_penerima_berkas,id',
            'nama_pengirim' => 'required|max:255',
            'tanggal_surat_masuk' => 'required|date',
            'asal_pengirim' => 'required|max:255',
            'tanda_tangan' => 'required',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.exists' => 'Nama penerima tidak valid.',
            'tujuan_penerima.required' => 'Tujuan wajib diisi.',
            'tujuan_penerima.exists' => 'Tujuan tidak valid.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tanggal_surat_masuk.required' => 'Tanggal masuk wajib diisi.',
            'asal_pengirim.required' => 'Asal pengirim wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        \App\Models\PenerimaanBerkasNonULT::create(
            array_merge(
                $request->only([
                    'tanggal_surat_masuk',
                    'nama_pengirim',
                    'asal_pengirim',
                    'tanda_tangan',
                ]),
                [
                    'userid' => auth()->user()->id,
                    'namapenerimaid' => $request->nama_penerima,
                    'tujuanpenerimaid' => $request->tujuan_penerima,
                ]
            )
        );

        return redirect()->route('penerimaan-berkas-non-ult.index')->with('success', 'Data penerimaan berkas non-ULT berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $namaPenerimaBerkas = \App\Models\NamaPenerimaBerkas::orderBy('nama_penerima')->get();
        $tujuanPenerimaBerkas = \App\Models\TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::where('userid', auth()->user()->id)->findOrFail($id);

        return view('penerimaan-berkas-non-ult.edit', compact('berkasNonULT', 'namaPenerimaBerkas', 'tujuanPenerimaBerkas'));
    }

    public function update(string $id, Request $request)
    {
        $berkasNonULT = \App\Models\PenerimaanBerkasNonULT::findOrFail($id);

        $request->validate([
            'nama_penerima' => 'required|exists:nama_penerima_berkas,id',
            'tujuan_penerima' => 'required|exists:tujuan_penerima_berkas,id',
            'nama_pengirim' => 'required|max:255',
            'tanggal_surat_masuk' => 'required|date',
            'asal_pengirim' => 'required|max:255',
            'tanda_tangan' => 'required',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.exists' => 'Nama penerima tidak valid.',
            'tujuan_penerima.required' => 'Tujuan wajib diisi.',
            'tujuan_penerima.exists' => 'Tujuan tidak valid.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tanggal_surat_masuk.required' => 'Tanggal masuk wajib diisi.',
            'asal_pengirim.required' => 'Asal pengirim wajib diisi.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);

        $berkasNonULT->update(
            array_merge(
                $request->only([
                    'nama_pengirim',
                    'tanggal_surat_masuk',
                    'asal_pengirim',
                    'tanda_tangan',
                ]),
                [
                    'namapenerimaid' => $request->nama_penerima,
                    'tujuanpenerimaid' => $request->tujuan_penerima,
                ]
            )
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
