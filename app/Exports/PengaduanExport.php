<?php

namespace App\Exports;

use App\Models\Layanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PengaduanExport implements FromCollection, WithHeadings, ShouldAutoSize
{

    /**
    * @return \Illuminate\Support\Collection
    */
    public function headings(): array
    {
        return [
            'Pegawai',
            'Kategori',
            'Jenis Layanan',
            'Status Layanan',
            'Tim Kerja',
            'Tanggal',
            'Identitas Pelapor',
            'Deskripsi Pengaduan',
            'Bukti Tindak Lanjut',
            'Tanggal Tindak Lanjut',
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
                    'kategori_pelapor' => $item->kategori_layanan->nama_kategori ?? '-',
                    'jenis_layanan' => $item->klasifikasi_layanan->nama_klasifikasi ?? '-',
                    'status_layanan' => $item->status_layanan->nama ?? '-',
                    'tim_kerja' => $item->tim_kerja->nama_tim ?? '-',
                    'tanggal' => $item->tanggal_masuk,
                    'nama_pelapor' => $item->nama_pelapor ?? '-',
                    'deskripsi_pengaduan' => $item->deskripsi_pengaduan,
                    'bukti_tindak_lanjut' => $item->bukti_tindak_lanjut,
                    'tanggal_tindak_lanjut' => $item->tanggal_tindak_lanjut,
                ];
            });
        } else {
            // Operator: hanya data miliknya
            return Layanan::where('userid', $user->id)->get()->map(function($item) {
                return [
                    'userid' => $item->user ? $item->user->name : '',
                    'kategoripelaporid' => $item->kategori_pelapor ? $item->kategori_pelapor->nama_kategori : '',
                    'klasifikasilayananid' => $item->klasifikasi_layanan ? $item->klasifikasi_layanan->nama_klasifikasi : '',
                    'statuslayananid' => $item->status_layanan ? $item->status_layanan->nama_status : '',
                    'timkerjaid' => $item->tim_kerja ? $item->tim_kerja->nama_tim : '',
                    'tanggal_masuk' => $item->tanggal_masuk,
                    'nama_pelapor' => $item->nama_pelapor,
                    'deskripsi_pengaduan' => $item->deskripsi_pengaduan,
                    'bukti_tindak_lanjut' => $item->bukti_tindak_lanjut,
                    'tanggal_tindak_lanjut' => $item->tanggal_tindak_lanjut,
                ];
            });
        }
    }
}
