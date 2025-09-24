<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SekretarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Data pengajuan audiensi (untuk chart pengajuan)
        $pengajuan = \App\Models\PengajuanAudiensi::select('status', 'created_at')
            ->where('status', '!=', 'draft')
            ->whereYear('created_at', date('Y'))
            ->get();
        return view('sekretaris.index', compact('pengajuan'));
    }

    public function showAll()
    {
        $query = request()->query('query');
        $limit = request()->query('limit', 10);

        $pengajuan = \App\Models\PengajuanAudiensi::with('user')
            ->where(function ($q) use ($query) {
            $q->where('perihal', 'like', "%{$query}%")
              ->orWhereHas('user', function ($q2) use ($query) {
                  $q2->where('name', 'like', "%{$query}%");
              });
            })
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'declined')")
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
        return view('sekretaris.data-pengajuan.index', compact('pengajuan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
