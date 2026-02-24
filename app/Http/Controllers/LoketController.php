<?php

namespace App\Http\Controllers;

use App\Services\ProductionApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class LoketController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient;
    }

    public function index(Request $request)
    {
        $setting = \App\Models\Settings::first();
        return view('antrian.loket.index', compact('setting'));
    }

    public function getData(Request $request)
    {
        $query = \App\Models\Counter::with([
            'user',
            'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
            },
        ]);

        if (auth()->user()->roleid != 1) {
            $query->where('userid', auth()->id());
        }

        // Order by created_at descending (newest first) by default
        $query->orderByDesc('created_at');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('name', function ($row) {
                return $row->name ?? '-';
            })
            ->editColumn('user_name', function ($row) {
                return $row->user->name ?? '-';
            })
            ->addColumn('current_queue', function ($row) {
                // Queue yang sedang dilayani
                $servingQueue = $row->queues->where('status', 'served')->first();
                return $servingQueue ? $servingQueue->number : 'Tidak Ada Antrian';
            })
            ->addColumn('status_display', function ($row) {
                if ($row->is_active) {
                    $servingQueue = $row->queues->where('status', 'served')->first();
                    if ($servingQueue) {
                        return '<span class="badge bg-primary">Sedang Melayani</span>';
                    } else {
                        return '<span class="badge bg-danger">Tidak Sedang Melayani</span>';
                    }
                } else {
                    return '<span class="badge bg-secondary">Tidak Aktif</span>';
                }
            })
            ->addColumn('action', function ($row) {
                $servingQueue = $row->queues->where('status', 'served')->first();
                
                $html = view('components.button-control-data', [
                    'item' => $row,
                    'prefixRoute' => 'antrian.loket',
                    'modalDeleteTarget' => '#modalDataDelete',
                    'accessName' => 'manage-antrian',
                    'useDataAttribute' => true,
                ])->render();
                
                if ($row->is_active && auth()->user()->roleid != 1) {
                    if (!$servingQueue) {
                        // Cek apakah ada antrian yang menunggu hari ini
                        $hasWaitingQueue = \App\Models\Queue::whereNull('counterid')
                            ->where('status', 'waiting')
                            ->whereDate('created_at', now()->toDateString())
                            ->exists();
                        
                        if ($hasWaitingQueue) {
                            $html .= '<button type="button" class="btn btn-success btn-sm ms-2 text-white" onclick="window.location.href=\'' . route('antrian.loket.called', $row->id) . '\'">Panggil Antrian</button>';
                        } else {
                            $html .= '<button type="button" class="btn btn-success btn-sm ms-2 text-white" disabled>Panggil Antrian</button>';
                        }
                    } else {
                        $html .= '<button type="button" class="btn btn-primary btn-sm ms-2 text-white" onclick="window.location.href=\'' . route('antrian.loket.finished', $row->id) . '\'">Selesai Melayani</button>';
                    }
                }
                
                return '<div class="d-flex gap-2 justify-content-center">' . $html . '</div>';
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->where('name', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['status_display', 'action'])
            ->smart(false)
            ->make(true);
    }

    public function create()
    {
        $operators = \App\Models\User::where('roleid', 4)->orderBy('name')->get();

        return view('antrian.loket.create', compact('operators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'userid' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $hasLoket = \App\Models\Counter::where('userid', $request->userid)->first();
        if ($hasLoket) {
            return back()->with('error', 'Operator sudah memiliki loket antrian. Silakan pilih operator lain.');
        }

        \App\Models\Counter::create([
            'userid' => $request->userid,
            'name' => $request->name,
            'is_active' => $request->is_active,
        ], [
            'userid.required' => 'Operator harus dipilih.',
            'userid.exists' => 'Operator tidak valid.',
            'name.required' => 'Nama loket wajib diisi.',
            'name.string' => 'Nama loket harus berupa string.',
            'name.max' => 'Nama loket tidak boleh melebihi 255 karakter.',
            'is_active.boolean' => 'Status loket harus berupa true atau false.',
        ]);

        return back()->with('success', 'Loket antrian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $operators = \App\Models\User::where('roleid', 4)->orderBy('name')->get();
        $loket = \App\Models\Counter::findOrFail($id);

        return view('antrian.loket.edit', compact('loket', 'operators'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'userid' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ], [
            'userid.required' => 'Operator harus dipilih.',
            'userid.exists' => 'Operator tidak valid.',
            'name.required' => 'Nama loket wajib diisi.',
            'name.string' => 'Nama loket harus berupa string.',
            'name.max' => 'Nama loket tidak boleh melebihi 255 karakter.',
            'is_active.boolean' => 'Status loket harus berupa true atau false.',
        ]);

        $loket = \App\Models\Counter::findOrFail($id);

        // Cek apakah operator sudah memiliki loket lain (kecuali loket yang sedang diedit)
        $hasLoket = \App\Models\Counter::where('userid', $request->userid)
            ->where('id', '!=', $id)
            ->first();
        if ($hasLoket) {
            return back()->with('error', 'Operator sudah memiliki loket antrian. Silakan pilih operator lain.');
        }

        $loket->update([
            'userid' => $request->userid,
            'name' => $request->name,
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Loket antrian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $loket = \App\Models\Counter::findOrFail($id);
        $loket->delete();

        return back()->with('success', 'Loket antrian berhasil dihapus.');
    }

    public function called($id)
    {
        $loket = \App\Models\Counter::findOrFail($id);

        // Ambil antrian dari LOCAL yang belum dipanggil (counterid null, status waiting)
        $antrian = \App\Models\Queue::whereNull('counterid')
            ->where('status', 'waiting')
            ->whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'asc')
            ->first();

        // Jika tidak ada di local, coba cek dari PRODUCTION
        if (! $antrian && $this->productionApi->isEnabled()) {
            try {
                $productionQueues = $this->productionApi->getQueues(now()->toDateString());

                // Filter: hanya yang counterid=null dan status=waiting
                $availableQueue = collect($productionQueues)
                    ->where('counterid', null)
                    ->where('status', 'waiting')
                    ->sortBy('id')
                    ->first();

                if ($availableQueue) {
                    // Buat queue di local berdasarkan data production
                    $antrian = \App\Models\Queue::create([
                        'number' => $availableQueue['number'],
                        'counterid' => $loket->id,
                        'status' => 'served',
                        'called_at' => now(),
                    ]);

                    // Update juga di production
                    $this->productionApi->updateQueueStatus(
                        $availableQueue['number'],
                        'served',
                        now()->format('Y-m-d H:i:s'),
                        null
                    );

                    Log::info('✅ Called queue from production', [
                        'number' => $antrian->number,
                        'counter' => $loket->name,
                    ]);

                    return back()->with('success', 'Antrian berhasil dipanggil (dari production).');
                }
            } catch (\Exception $e) {
                Log::error('Failed to call queue from production', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Jika ada di local, update local + production
        if ($antrian) {
            $antrian->update([
                'counterid' => $loket->id,
                'status' => 'served',
                'called_at' => now(),
            ]);

            // Update juga di production
            if ($this->productionApi->isEnabled()) {
                try {
                    $this->productionApi->updateQueueStatus(
                        $antrian->number,
                        'served',
                        now()->format('Y-m-d H:i:s'),
                        null
                    );

                    Log::info('✅ Called queue and synced to production', [
                        'number' => $antrian->number,
                        'counter' => $loket->name,
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Queue called locally but failed to sync to production', [
                        'number' => $antrian->number,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return back()
                ->with('success', 'Antrian berhasil dipanggil.')
                ->with('play_audio_called_queue', true);
        }

        return back()->with('error', 'Tidak ada antrian yang dapat dipanggil.');
    }

    public function finish($id)
    {
        $loket = \App\Models\Counter::findOrFail($id);

        // Ambil antrian yang sedang dilayani di loket ini
        $antrian = \App\Models\Queue::where('counterid', $loket->id)
            ->where('status', 'served')
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($antrian) {
            $antrian->update([
                'status' => 'finished',
                'finished_at' => now(),
            ]);

            // Update juga di production
            if ($this->productionApi->isEnabled()) {
                try {
                    $this->productionApi->updateQueueStatus(
                        $antrian->number,
                        'finished',
                        null,
                        now()->format('Y-m-d H:i:s')
                    );

                    Log::info('✅ Finished queue and synced to production', [
                        'number' => $antrian->number,
                        'counter' => $loket->name,
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Queue finished locally but failed to sync to production', [
                        'number' => $antrian->number,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // Membunyikan audio (frontend)
            return back()
                ->with('success', 'Antrian telah diselesaikan.')
                ->with('play_audio_finish_queue', true);
        }

        return back()->with('error', 'Tidak ada antrian yang sedang dilayani.');
    }
}
