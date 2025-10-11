<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Counter;


class RuangTungguController extends Controller
{
    public function index()
    {
        $lokets = \App\Models\Counter::with([
                'user',
                'queues' => function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                    ->orderBy('id', 'asc');
                }
            ])
            ->get();

        foreach ($lokets as $loket) {
            // Queue waiting berikutnya
            $loket->waitingQueue = $loket->queues->where('status', 'waiting')->first();
            // Queue yang sedang dilayani
            $loket->servingQueue = $loket->queues->where('status', 'served')->first();
        }

        return view('antrian.ruang-tunggu.index', compact('lokets'));
    }
}
