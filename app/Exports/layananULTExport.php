<?php

namespace App\Exports;

use App\Models\LayananULT;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class layananULTExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function headings(): array
    {
        return [
            'Pegawai',
            'Jenis Layanan',
            'Tim Kerja',
            'Tanggal',
            'Nama',
            'Asal',
            'Tujuan',
            'Deskripsi',
            'Bukti Tindaklanjut'
        ];
    }

    /**
     * @return \Illuminate\Support\Collection
     */

    public function collection()
    {
        $user = auth()->user();
        if ($user->roles->id === 1) {
            return LayananULT::all()->map(function($item) {
                return [
                    'userid' => $item->user->name,
                    'tanggal' => $item->tanggal,
                    'nama' => $item->nama,
                    'asal' => $item->asal,
                    'tujuan' => $item->tujuan,
                    'klasifikasi_layanan' => $item->klasifikasi_layanan->nama_klasifikasi,
                    'deskripsi' => $item->deskripsi,
                    'tim_kerja' => $item->tim_kerja->nama_tim,
                    'bukti_tindaklanjut' => $item->bukti_tindaklanjut
                ];
            });
        } else {
            return LayananULT::where('userid', $user->id)->get()->map(function($item) {
                return [
                    'userid' => $item->user->name,
                    'klasifikasi_layanan' => $item->klasifikasi_layanan->nama_klasifikasi,
                    'tim_kerja' => $item->tim_kerja->nama_tim,
                    'tanggal' => $item->tanggal,
                    'nama' => $item->nama,
                    'asal' => $item->asal,
                    'tujuan' => $item->tujuan,
                    'deskripsi' => $item->deskripsi,
                    'bukti_tindaklanjut' => $item->bukti_tindaklanjut
                ];
            });
        }
    }
}
