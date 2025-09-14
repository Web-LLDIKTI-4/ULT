<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoketController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 5);
        $search = $request->query('search');
        $lokets = \App\Models\Counter::with([
            'services',
            'queues' => function ($query) {
            $query->whereDate('created_at', now()->toDateString())
                  ->orderBy('id', 'asc');
            }
        ])
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->paginate($limit);

        foreach ($lokets as $loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'serving')->first();
        }

        return view('antrian.loket.index', compact('lokets'));
    }

    public function create()
    {
        $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.loket.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serviceid' => 'required|exists:services,id',
            'is_active' => 'boolean',
        ]);

        \App\Models\Counter::create([
            'name' => $request->name,
            'serviceid' => $request->serviceid,
            'is_active' => $request->is_active,
        ], [
            'name.required' => 'Nama loket wajib diisi.',
            'name.string' => 'Nama loket harus berupa string.',
            'name.max' => 'Nama loket tidak boleh melebihi 255 karakter.',
            'serviceid.required' => 'Layanan wajib dipilih.',
            'serviceid.exists' => 'Layanan yang dipilih tidak valid.',
            'is_active.boolean' => 'Status loket harus berupa true atau false.',
        ]);

        return back()->with('success', 'Loket antrian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $loket = \App\Models\Counter::findOrFail($id);
        $services = \App\Models\Services::where('is_active', true)->get();
        return view('antrian.loket.edit', compact('loket', 'services'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serviceid' => 'required|exists:services,id',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama loket wajib diisi.',
            'name.string' => 'Nama loket harus berupa string.',
            'name.max' => 'Nama loket tidak boleh melebihi 255 karakter.',
            'serviceid.required' => 'Layanan wajib dipilih.',
            'serviceid.exists' => 'Layanan yang dipilih tidak valid.',
            'is_active.boolean' => 'Status loket harus berupa true atau false.',
        ]);

        $loket = \App\Models\Counter::findOrFail($id);
        $loket->update([
            'name' => $request->name,
            'serviceid' => $request->serviceid,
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

        \Log::info($antrian);
        if ($antrian) {
            $antrian->update([
                'counterid' => $loket->id,
                'status' => 'serving',
                'called_at' => now(),
            ]);
            return back()->with('success', 'Antrian berhasil dipanggil.');
        }

        return back()->with('error', 'Tidak ada antrian yang dapat dipanggil.');
    }

    public function finish ($id)
    {
        $loket = \App\Models\Counter::findOrFail($id);

        // Ambil antrian yang sedang dilayani di loket ini
        $antrian = \App\Models\Queue::where('counterid', $loket->id)
            ->where('status', 'serving')
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($antrian) {
            $antrian->update([
                'status' => 'finished',
                'finished_at' => now(),
            ]);
            return back()->with('success', 'Antrian berhasil diselesaikan.');
        }

        return back()->with('error', 'Tidak ada antrian yang sedang dilayani.');
    }
}
