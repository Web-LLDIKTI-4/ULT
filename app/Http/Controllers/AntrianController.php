<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Queue::whereDate('created_at', now()->toDateString())
            ->orderBy('created_at', 'desc');

        $queues = $query->get();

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
