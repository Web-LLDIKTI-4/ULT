<?php

namespace App\Exports;

use App\Models\Layanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LayananExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */  
    public function headings(): array
    {
        return [
            'Pegawai',
            'Jenis Pelayanan',
            'Kategori Pelapor',
            'Jenis Layanan',
            'Status Layanan',
            'Tim Kerja',
            'Tanggal',
            'Identitas Pelapor',
            'Deskripsi Pengaduan',
            'Bukti Tindaklanjut',
            'Tanggal Tindaklanjut',
        ];
    }
    
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $user = auth()->user();
        if ($user->roles->id === 1) {
            // Admin: semua data
            return Layanan::all()->map(function($item) {
                return [
                    'userid' => $item->user->name ?? '-',
                    'jenispelayananid' => $item->jenis_pelayanan->nama_jenis_pelayanan ?? '-',
                    'kategoripelaporid' => $item->kategori_layanan->nama_kategori ?? '-',
                    'klasifikasilayananid' => $item->klasifikasi_layanan->nama_klasifikasi ?? '-',
                    'statuslayananid' => $item->status_layanan->nama ?? '-',
                    'timkerjaid' => $item->tim_kerja->nama_tim ?? '-',
                    'tanggal' => $item->tanggal,
                    'nama' => $item->nama ?? '-',
                    'deskripsi' => $item->deskripsi,
                    'bukti_tindaklanjut' => $item->bukti_tindaklanjut,
                    'tanggal_tindaklanjut' => $item->tanggal_tindaklanjut,
                ];
            });
        } else {
            // Operator: hanya data miliknya
            return Layanan::where('userid', $user->id)->get()->map(function($item) {
                return [
                    'userid' => $item->user ? $item->user->name : '',
                    'jenispelayananid' => $item->jenis_pelayanan ? $item->jenis_pelayanan->nama_jenis_pelayanan : '',
                    'kategoripelaporid' => $item->kategori_pelapor ? $item->kategori_pelapor->nama_kategori : '',
                    'klasifikasilayananid' => $item->klasifikasi_layanan ? $item->klasifikasi_layanan->nama_klasifikasi : '',
                    'statuslayananid' => $item->status_layanan ? $item->status_layanan->nama_status : '',
                    'timkerjaid' => $item->tim_kerja ? $item->tim_kerja->nama_tim : '',
                    'tanggal' => $item->tanggal,
                    'nama' => $item->nama ?? '-',
                    'deskripsi' => $item->deskripsi,
                    'bukti_tindaklanjut' => $item->bukti_tindaklanjut,
                    'tanggal_tindaklanjut' => $item->tanggal_tindaklanjut,
                ];
            });
        }
    }
}
