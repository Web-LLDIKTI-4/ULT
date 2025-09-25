<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoketController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 5);
        $search = $request->query('search');
        
        if (auth()->user()->roleid == 1) {
            $lokets = \App\Models\Counter::with([
                'user',
                'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
                }
            ])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate($limit);
        } else {
            $lokets = \App\Models\Counter::with([
                'user',
                'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
                }
            ])
            ->where('userid', auth()->id())
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate($limit);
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
        $operator = \App\Models\User::where('status_account', 'active')->get();
        $loket = \App\Models\Counter::findOrFail($id);
        return view('antrian.loket.edit', compact('loket', 'services'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'userid' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ], [
            'userid.required' => 'Operator wajib dipilih.',
            'userid.exists' => 'Operator yang dipilih tidak valid.',
            'name.required' => 'Nama loket wajib diisi.',
            'name.string' => 'Nama loket harus berupa string.',
            'name.max' => 'Nama loket tidak boleh melebihi 255 karakter.',
            'is_active.boolean' => 'Status loket harus berupa true atau false.',
        ]);

        $loket = \App\Models\Counter::findOrFail($id);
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
            ->where('status', 'served')
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($antrian) {
            $antrian->update([
                'status' => 'finished',
                'finished_at' => now(),
            ]);
            return back()->with('success', 'Antrian telah diselesaikan.');
        }

        return back()->with('error', 'Tidak ada antrian yang sedang dilayani.');
    }
}
