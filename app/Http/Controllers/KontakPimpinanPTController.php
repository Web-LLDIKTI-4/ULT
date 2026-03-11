<?php

namespace App\Http\Controllers;

use App\Models\KontakPimpinanPT;
use App\Models\PergururanTinggi;
use Illuminate\Http\Request;

class KontakPimpinanPTController extends Controller
{
    public function index()
    {
        return view('kontak-pimpinan-pt.index');
    }

    public function getData () {
        $kontakPimpinanPT = KontakPimpinanPT::with('perguruanTinggi')->orderBy('nama_pimpinan');
        return datatables()->of($kontakPimpinanPT)
            ->addIndexColumn()
            ->addColumn('nama_pt', function ($row) {
                return $row->perguruanTinggi->nama_pt ?? '-';
            })
            ->addColumn('nama_pimpinan', function ($row) {
                return $row->nama_pimpinan ?? '-';
            })
            ->addColumn('kontak', function ($row) {
                return $row->kontak ?? '-';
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
            ->rawColumns(['sudah_di_group', 'action'])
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
            'sudah_di_group' => 'nullable|string|max:255',
            'status_update' => 'nullable|string|max:255',
        ], [
            'perguruantinggiid.required' => 'Perguruan Tinggi harus dipilih.',
            'perguruantinggiid.exists' => 'Perguruan Tinggi yang dipilih tidak valid.',
            'nama_pimpinan.string' => 'Nama Pimpinan harus berupa teks.',
            'nama_pimpinan.max' => 'Nama Pimpinan tidak boleh lebih dari 255 karakter.',
            'kontak.string' => 'Kontak harus berupa teks.',
            'kontak.max' => 'Kontak tidak boleh lebih dari 255 karakter.',
            'sudah_di_group.string' => 'Sudah di Group harus berupa teks.',
            'sudah_di_group.max' => 'Sudah di Group tidak boleh lebih dari 255 karakter.',
            'status_update.string' => 'Status Update harus berupa teks.',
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
            'sudah_di_group' => 'nullable|string|max:255',
            'status_update' => 'nullable|string|max:255',
        ], [
            'perguruantinggiid.required' => 'Perguruan Tinggi harus dipilih.',
            'perguruantinggiid.exists' => 'Perguruan Tinggi yang dipilih tidak valid.',
            'nama_pimpinan.string' => 'Nama Pimpinan harus berupa teks.',
            'nama_pimpinan.max' => 'Nama Pimpinan tidak boleh lebih dari 255 karakter.',
            'kontak.string' => 'Kontak harus berupa teks.',
            'kontak.max' => 'Kontak tidak boleh lebih dari 255 karakter.',
            'sudah_di_group.string' => 'Sudah di Group harus berupa teks.',
            'sudah_di_group.max' => 'Sudah di Group tidak boleh lebih dari 255 karakter.',
            'status_update.string' => 'Status Update harus berupa teks.',
            'status_update.max' => 'Status Update tidak boleh lebih dari 255 karakter.',
        ]);

        $kontakPimpinanPT->update($validatedData);

        return redirect()->route('kontak-pimpinan-pt.index')->with('success', 'Kontak Pimpinan PT berhasil diperbarui.');
    }

    public function destroy (String $id) {
        $kontakPimpinanPT = KontakPimpinanPT::findOrFail($id);
        $kontakPimpinanPT->delete();

        return redirect()->route('kontak-pimpinan-pt.index')->with('success', 'Berhasil menghapus data!');
    }
}
