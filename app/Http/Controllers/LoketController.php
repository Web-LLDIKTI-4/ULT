<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductionApiClient;
use Illuminate\Support\Facades\Log;

class LoketController extends Controller
{
    protected $productionApi;

    public function __construct()
    {
        $this->productionApi = new ProductionApiClient();
    }

    public function index(Request $request)
    {
        if (auth()->user()->roleid == 1) {
            $lokets = \App\Models\Counter::with([
                'user',
                'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
                }
            ])
            ->get();
        } else {
            $lokets = \App\Models\Counter::with([
                'user',
                'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
                }
            ])
            ->where('userid', auth()->id())
            ->get();
        }

        // Coba ambil data tambahan dari production via API
        if ($this->productionApi->isEnabled()) {
            try {
                $productionQueues = $this->productionApi->getQueues(now()->toDateString());

                if (!empty($productionQueues)) {
                    // Merge queue dari production ke loket
                    foreach ($lokets as $loket) {
                        $localQueueNumbers = $loket->queues->pluck('number');
                        $additionalQueues = collect($productionQueues)->filter(function($queue) use ($localQueueNumbers, $loket) {
                            return $queue['counter_id'] == $loket->id && !$localQueueNumbers->contains($queue['number']);
                        });

                        if ($additionalQueues->isNotEmpty()) {
                            // Convert array to object untuk compatibility
                            $additionalQueues = $additionalQueues->map(function($q) {
                                return (object) $q;
                            });
                            // Merge dengan queues yang ada
                            $loket->queues = $loket->queues->merge($additionalQueues);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Failed to fetch production queues for loket: ' . $e->getMessage());
            }
        }

        foreach ($lokets as $loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'served')->first();
        }

        return view('antrian.loket.index', compact('lokets'));
    }

    public function create()
    {
        $operators = \App\Models\User::where('roleid', 4)->get();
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
        $operators = \App\Models\User::where('roleid', 5)->get();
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

        // Ambil antrian pertama yang belum memiliki counterid dan status 'waiting'
        $antrian = \App\Models\Queue::whereNull('counterid')
            ->where('status', 'waiting')
            ->whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'asc')
            ->first();

        if ($antrian) {
            $antrian->update([
                'counterid' => $loket->id,
                'status' => 'served',
                'called_at' => now(),
                'served_at' => now(),
            ]);
            // Update akan otomatis sync ke production melalui model event

            return back()->with('success', 'Antrian berhasil dipanggil.');
        }

        return back()->with('error', 'Tidak ada antrian yang dapat dipanggil.');
    }

    public function finish ($id)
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
            // Update akan otomatis sync ke production melalui model event
            
            return back()->with('success', 'Antrian telah diselesaikan.');
        }

        return back()->with('error', 'Tidak ada antrian yang sedang dilayani.');
    }
}
