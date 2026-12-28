<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TransferDataPenggunaController extends Controller
{
    /** Ringkasan jumlah data milik pengguna untuk modal transfer */
    public function show(User $user)
    {
        Gate::authorize('transfer', $user);

        $data = [];
        foreach (User::DATA_TRANSFER as $table => [$column, $label]) {
            if ($jumlah = DB::table($table)->where($column, $user->id)->count()) {
                $data[] = compact('label', 'jumlah');
            }
        }

        return response()->json([
            'data' => $data,
            'role' => $user->roles->jenis_role ?? 'Tanpa role',
            'tujuan' => $this->calonTujuan($user)->orderBy('name')->get(['id', 'name', 'username'])
                ->map(fn (User $tujuan) => ['id' => $tujuan->id, 'nama' => "{$tujuan->name} ({$tujuan->username})"]),
        ]);
    }

    public function store(Request $request, User $user)
    {
        Gate::authorize('transfer', $user);

        $request->validate([
            'tujuan' => ['required', 'integer', Rule::notIn([$user->id]), Rule::exists('users', 'id')->where('roleid', $user->roleid)],
        ], [
            'tujuan.required' => 'Pengguna tujuan harus dipilih.',
            'tujuan.not_in' => 'Pengguna tujuan tidak boleh sama dengan pengguna asal.',
            'tujuan.exists' => 'Pengguna tujuan harus memiliki role yang sama dengan pengguna asal.',
            'tujuan.*' => 'Pengguna tujuan tidak valid.',
        ]);

        $tujuan = User::findOrFail($request->tujuan);

        [$hasil, $loketDilewati] = DB::transaction(function () use ($request, $user, $tujuan) {
            $hasil = [];
            $loketDilewati = false;

            foreach (User::DATA_TRANSFER as $table => [$column, $label]) {
                $milikAsal = DB::table($table)->where($column, $user->id);

                // Satu operator hanya boleh punya satu loket
                if ($table === 'counters' && DB::table($table)->where($column, $tujuan->id)->exists()) {
                    $loketDilewati = $milikAsal->exists();

                    continue;
                }

                if ($jumlah = $milikAsal->update([$column => $tujuan->id])) {
                    $hasil[] = "$label: $jumlah";
                }
            }

            if ($hasil) {
                $request->user()->logPengguna(
                    $request,
                    'Transfer Data Pengguna',
                    "Mentransfer data dari {$user->name} (ID {$user->id}) ke {$tujuan->name} (ID {$tujuan->id}). ".implode(', ', $hasil)
                );
            }

            return [$hasil, $loketDilewati];
        });

        $catatanLoket = $loketDilewati ? " Loket tidak dipindahkan karena {$tujuan->name} sudah memiliki loket." : '';

        if (! $hasil) {
            return back()->with('error', "Tidak ada data {$user->name} yang ditransfer.".$catatanLoket);
        }

        return back()->with('success', "Data {$user->name} berhasil ditransfer ke {$tujuan->name} (".implode(', ', $hasil).').'.$catatanLoket);
    }

    /** Data hanya boleh pindah ke pengguna lain dengan role yang sama */
    private function calonTujuan(User $user): Builder
    {
        return User::where('roleid', $user->roleid)->whereKeyNot($user->id);
    }
}
