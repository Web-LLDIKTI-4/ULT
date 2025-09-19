<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RuangTungguController extends Controller
{
    public function index()
    {
        $loket = \App\Models\Counter::with('queues')->where('userid', auth()->id())->first();

        if ($loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->sortBy('created_at')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'served')->sortByDesc('updated_at')->first();
        }

        return view('antrian.ruang-tunggu.index', compact('loket'));
    }
}
