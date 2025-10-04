<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->input('limit', 5);
        $created_at = $request->input('created_at', 'today'); // Default to 'today'
        $status = $request->input('status');

        $query = \App\Models\Queue::query();

        // Filter by created_at, default is today
        if ($created_at === 'today') {
            $query->whereDate('created_at', now()->toDateString());
        } elseif ($created_at === 'this_week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($created_at === 'this_month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        } elseif ($created_at === 'this_year') {
            $query->whereYear('created_at', now()->year);
        }

        // Filter by status if provided
        if ($status) {
            $query->where('status', $status);
        } else {
            // Default: show only these statuses
            $query->whereIn('status', ['waiting', 'served', 'finished']);
        }

        // Always order by created_at ascending, then by status
        $query->orderBy('created_at', 'asc')->orderByRaw("FIELD(status, 'waiting')");

        $queues = $query->paginate($limit);

        return view('antrian.index', compact('queues'));
    }

    public function destroy($id)
    {
        $queue = \App\Models\Queue::findOrFail($id);
        $queue->delete();

        return back()->with('success', 'Data antrian berhasil dihapus.');
    }

    public function status ($id) {
        $status = \App\Models\Queue::where('id', $id)
            ->where('status', '!=', 'waiting')
            ->exists();
        
        return view('antrian.status', compact('status'));
    }
}
