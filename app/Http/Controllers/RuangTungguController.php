<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RuangTungguController extends Controller
{
    public function index()
    {
        $lokets = \App\Models\Counter::with(['services', 'queues'])->get();

        foreach ($lokets as $loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'serving')->first();
        }
        
        return view('antrian.ruang-tunggu.index', compact('lokets'));
    }
}
