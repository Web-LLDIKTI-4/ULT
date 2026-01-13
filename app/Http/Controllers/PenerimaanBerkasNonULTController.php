<?php

namespace App\Http\Controllers;

use App\Models\NamaPenerimaBerkas;
use App\Models\PenerimaanBerkasNonULT;
use App\Models\TujuanPenerimaBerkas;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class PenerimaanBerkasNonULTController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tujuanPenerimaBerkas = TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();
        $setting = \App\Models\Settings::first();

        return view('penerimaan-berkas-non-ult.index', compact('tujuanPenerimaBerkas', 'setting'));
    }

    /**
     * Get data for DataTables (Yajra)
     */
    public function getData(Request $request)
    {
        $query = $this->getBerkasQuery();

        // Order by created_at descending (newest first) by default
        $query->orderByDesc('created_at');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('nama_pengirim', function ($row) {
                return $row->nama_pengirim ?? '-';
            })
            ->editColumn('tujuan_penerima', function ($row) {
                return $row->tujuanPenerimaBerkas->tujuan_penerima ?? '';
            })
            ->editColumn('nama_penerima', function ($row) {
                return $row->namaPenerimaBerkas->nama_penerima ?? '';
            })
            ->editColumn('tanggal_surat_masuk', function ($row) {
                return \Carbon\Carbon::parse($row->tanggal_surat_masuk)->translatedFormat('d F Y, H:i').' WIB';
            })
            ->editColumn('nama_berkas', function ($row) {
                return $row->nama_berkas ?? '';
            })
            ->editColumn('nama_penerima_berkas', function ($row) {
                return $row->nama_penerima_berkas ?? '';
            })
            ->addColumn('tanggal_diterima_display', function ($row) {
                $html = '';
                if ($row->tanggal_diterima) {
                    $html .= '<b><i>Diterima Operator Persuratan :</i></b> <br />';
                    $html .= \Carbon\Carbon::parse($row->tanggal_diterima)->translatedFormat('d F Y, H:i').' WIB';
                }
                if ($row->tanggal_diterima_pegawai) {
                    if ($row->tanggal_diterima) {
                        $html .= '<br />';
                    }
                    $html .= '<b><i>Diterima Pegawai YBS : </i></b> <br />';
                    $html .= \Carbon\Carbon::parse($row->tanggal_diterima_pegawai)->translatedFormat('d F Y, H:i').' WIB';
                }
                return $html;
            })
            ->addColumn('action', function ($row) {
                return view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'penerimaan-berkas-non-ult',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-penerimaan-berkas-non-ult',
                    'useDataAttribute' => true,
                ])->render();
            })
            ->filterColumn('nama_pengirim', function ($query, $keyword) {
                $query->where('nama_pengirim', 'like', "%{$keyword}%");
            })
            ->filterColumn('tujuan_penerima', function ($query, $keyword) {
                $query->whereHas('tujuanPenerimaBerkas', function ($q) use ($keyword) {
                    $q->where('tujuan_penerima', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('nama_penerima', function ($query, $keyword) {
                $query->whereHas('namaPenerimaBerkas', function ($q) use ($keyword) {
                    $q->where('nama_penerima', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('nama_berkas', function ($query, $keyword) {
                $query->where('nama_berkas', 'like', "%{$keyword}%");
            })
            ->filterColumn('nama_penerima_berkas', function ($query, $keyword) {
                $query->where('nama_penerima_berkas', 'like', "%{$keyword}%");
            })
            ->rawColumns(['tanggal_diterima_display', 'action'])
            ->smart(false)
            ->make(true);
    }

    /**
     * Get query builder for berkas based on user permission
     */
    private function getBerkasQuery()
    {
        $query = PenerimaanBerkasNonULT::with(['namaPenerimaBerkas', 'tujuanPenerimaBerkas'])
            ->orderBy('created_at', 'desc');

        // Filter by user if not has manage permission
        if (! auth()->user()->hasPermission('manage-penerimaan-berkas-ult')) {
            $query->where('userid', auth()->id());
        }

        return $query;
    }

    /**
     * Update status penerimaan berkas (toggle)
     */
    public function updateStatusPenerimaanBerkasNonULT(Request $request, string $id): JsonResponse|RedirectResponse
    {
        try {
            $berkasNonULT = PenerimaanBerkasNonULT::findOrFail($id);

            $this->toggleStatusPenerimaanBerkas($berkasNonULT);

            $message = 'Status penerimaan berkas non-ULT berhasil diperbarui.';

            return $this->handleResponse($request, true, $message, $berkasNonULT);

        } catch (\Exception $e) {
            $errorMessage = 'Gagal memperbarui status: '.$e->getMessage();

            return $this->handleResponse($request, false, $errorMessage, null, 500);
        }
    }

    /**
     * Toggle status penerimaan berkas
     */
    private function toggleStatusPenerimaanBerkas(PenerimaanBerkasNonULT $berkas): void
    {
        $isReceived = $berkas->status_penerimaan_berkas === 'Sudah Diterima';

        $berkas->update([
            'status_penerimaan_berkas' => $isReceived ? 'Belum Diterima' : 'Sudah Diterima',
            'tanggal_diterima' => $isReceived ? null : now('Asia/Jakarta'),
        ]);
    }

    /**
     * Handle response for AJAX and traditional requests
     */
    private function handleResponse(
        Request $request,
        bool $success,
        string $message,
        ?PenerimaanBerkasNonULT $berkas = null,
        int $statusCode = 200
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson() || $request->ajax()) {
            $response = [
                'success' => $success,
                'message' => $message,
            ];

            if ($berkas) {
                $response['data'] = [
                    'id' => $berkas->id,
                    'status_penerimaan_berkas' => $berkas->status_penerimaan_berkas,
                    'tanggal_diterima' => $berkas->tanggal_diterima
                        ? Carbon::parse($berkas->tanggal_diterima)->translatedFormat('d F Y, H:i')
                        : null,
                ];
            }

            return response()->json($response, $statusCode);
        }

        $flashType = $success ? 'success' : 'error';

        return back()->with($flashType, $message);
    }

    /**
     * Update signature pegawai
     */
    public function updateSignPegawai(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama_berkas' => 'required',
            'nama_penerima_berkas' => 'required',
            'tanda_tangan_pegawai' => 'required',
        ], [
            'nama_berkas.required' => 'Nama berkas wajib diisi.',
            'nama_penerima_berkas.required' => 'Nama penerima berkas wajib diisi.',
            'tanda_tangan_pegawai.required' => 'Tanda tangan pegawai wajib diisi.',
        ]);

        $berkasNonULT = PenerimaanBerkasNonULT::findOrFail($id);

        $berkasNonULT->update([
            'nama_berkas' => $validated['nama_berkas'],
            'nama_penerima_berkas' => $validated['nama_penerima_berkas'],
            'tanda_tangan_pegawai' => $validated['tanda_tangan_pegawai'],
            'tanggal_diterima_pegawai' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pegawai berhasil menerima berkas dan menandatangani.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $query = PenerimaanBerkasNonULT::with(['namaPenerimaBerkas', 'tujuanPenerimaBerkas']);

        // Filter by user if not has full permission
        if (! $this->hasFullPermission()) {
            $query->where('userid', auth()->id());
        }

        $berkasNonULT = $query->findOrFail($id);

        return view('penerimaan-berkas-non-ult.show', compact('berkasNonULT'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $namaPenerimaBerkas = NamaPenerimaBerkas::orderBy('nama_penerima')->get();
        $tujuanPenerimaBerkas = TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();

        return view('penerimaan-berkas-non-ult.create', compact('namaPenerimaBerkas', 'tujuanPenerimaBerkas'));
    }

    /**
     * Check if user has full permission
     */
    private function hasFullPermission(): bool
    {
        return auth()->user()->hasPermission('manage-penerimaan-berkas-ult')
            && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBerkasData($request);

        PenerimaanBerkasNonULT::create([
            'userid' => auth()->id(),
            'namapenerimaid' => $validated['nama_penerima'],
            'tujuanpenerimaid' => $validated['tujuan_penerima'],
            'nama_pengirim' => $validated['nama_pengirim'],
            'tanggal_surat_masuk' => $validated['tanggal_surat_masuk'],
            'asal_pengirim' => $validated['asal_pengirim'],
            'tanda_tangan' => $validated['tanda_tangan'],
        ]);

        return redirect()
            ->route('penerimaan-berkas-non-ult.index')
            ->with('success', 'Data penerimaan berkas non-ULT berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $namaPenerimaBerkas = NamaPenerimaBerkas::orderBy('nama_penerima')->get();
        $tujuanPenerimaBerkas = TujuanPenerimaBerkas::orderBy('tujuan_penerima')->get();
        $berkasNonULT = PenerimaanBerkasNonULT::findOrFail($id);

        return view('penerimaan-berkas-non-ult.edit', compact(
            'berkasNonULT',
            'namaPenerimaBerkas',
            'tujuanPenerimaBerkas'
        ));
    }

    /**
     * Validate berkas data
     */
    private function validateBerkasData(Request $request): array
    {
        return $request->validate([
            'nama_penerima' => 'required|exists:nama_penerima_berkas,id',
            'tujuan_penerima' => 'required|exists:tujuan_penerima_berkas,id',
            'nama_pengirim' => 'required|max:255',
            'tanggal_surat_masuk' => 'required|date',
            'asal_pengirim' => 'required|max:255',
            'nama_berkas' => 'max:255',
            'tanda_tangan' => 'required',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.exists' => 'Nama penerima tidak valid.',
            'tujuan_penerima.required' => 'Tujuan wajib diisi.',
            'tujuan_penerima.exists' => 'Tujuan tidak valid.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'tanggal_surat_masuk.required' => 'Tanggal masuk wajib diisi.',
            'asal_pengirim.required' => 'Asal pengirim wajib diisi.',
            'asal_pengirim.max' => 'Asal pengirim tidak boleh lebih dari 255 karakter.',
            'nama_berkas.max' => 'Nama berkas tidak boleh lebih dari 255 karakter.',
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $berkasNonULT = PenerimaanBerkasNonULT::findOrFail($id);
        $validated = $this->validateBerkasData($request);

        $berkasNonULT->update([
            'namapenerimaid' => $validated['nama_penerima'],
            'tujuanpenerimaid' => $validated['tujuan_penerima'],
            'nama_pengirim' => $validated['nama_pengirim'],
            'tanggal_surat_masuk' => $validated['tanggal_surat_masuk'],
            'asal_pengirim' => $validated['asal_pengirim'],
            'nama_berkas' => auth()->user()->hasPermission('manage-penerimaan-berkas-ult') && auth()->user()->hasPermission('manage-penerimaan-berkas-non-ult') ? $validated['nama_berkas'] : null,
            'tanda_tangan' => $validated['tanda_tangan'],
        ]);

        return redirect()
            ->route('penerimaan-berkas-non-ult.index')
            ->with('success', 'Data penerimaan berkas non-ULT berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $berkasNonULT = PenerimaanBerkasNonULT::findOrFail($id);
        $berkasNonULT->delete();

        return back()->with('success', 'Data penerimaan berkas non-ULT berhasil dihapus.');
    }
}
