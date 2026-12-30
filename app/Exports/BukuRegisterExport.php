<?php

namespace App\Exports;

use App\Models\BukuRegisterPelayananInformasiPublik;
use Illuminate\Support\LazyCollection;

class BukuRegisterExport extends StreamedExport
{
    protected function columns(): array
    {
        return [
            'No' => ['width' => 6, 'center' => true],
            'Nomor Register' => ['width' => 20],
            'Nama Pemohon' => ['width' => 28],
            'Asal Pemohon' => ['width' => 32],
            'Kontak Pemohon' => ['width' => 25],
            'Kategori Informasi' => ['width' => 25],
            'Informasi yang Diminta' => ['width' => 50, 'wrap' => true],
            'Tujuan Permintaan Informasi' => ['width' => 45, 'wrap' => true],
            'Waktu Permintaan Informasi' => ['width' => 18],
            'Waktu dan Tanggapan Permohonan' => ['width' => 20],
            'Waktu Penyelesaian Permintaan Informasi' => ['width' => 24],
            'Waktu Penerimaan Keberatan' => ['width' => 18],
            'Alasan Pengajuan Keberatan' => ['width' => 45, 'wrap' => true],
            'Waktu Pemberian dan Tanggapan dan Keberatan' => ['width' => 26],
            'Waktu Penyelesaian Keberatan' => ['width' => 20],
            'Komisi Informasi' => ['width' => 22],
            'PTUN (Banding)' => ['width' => 20],
            'MA (Kasasi)' => ['width' => 20],
            'Status Permohonan' => ['width' => 20],
        ];
    }

    public function collection(): LazyCollection
    {
        $query = BukuRegisterPelayananInformasiPublik::with('kategori_informasi');

        if (! $this->filterIds($query) && ! empty($this->filters['query'])) {
            $query->whereAny([
                'nomor_register', 'nama_pemohon', 'asal_pemohon', 'kontak_pemohon', 'informasi_yang_diminta',
                'tujuan_permintaan_informasi', 'alasan_pengajuan_keberatan', 'komisi_informasi', 'ptun_banding',
                'ma_kasasi', 'status_permohonan',
            ], 'like', "%{$this->filters['query']}%");
        }

        return $this->stream($query, direction: 'asc');
    }

    protected function map($row): array
    {
        $hari = fn ($value) => $value ? "{$value} Hari" : '';

        return [
            $this->rowNumber,
            $row->nomor_register,
            $row->nama_pemohon,
            $row->asal_pemohon,
            $row->kontak_pemohon,
            $row->kategori_informasi?->nama_kategori_informasi,
            $row->informasi_yang_diminta,
            $row->tujuan_permintaan_informasi,
            $this->formatDate($row->waktu_permintaan_informasi),
            $this->formatDate($row->waktu_dan_tanggapan_permohonan),
            $hari($row->waktu_penyelesaian_permintaan_informasi),
            $this->formatDate($row->waktu_penerimaan_keberatan),
            $row->alasan_pengajuan_keberatan,
            $this->formatDate($row->waktu_pemberian_dan_tanggapan_dan_keberatan),
            $hari($row->waktu_penyelesaian_keberatan),
            $row->komisi_informasi,
            $row->ptun_banding,
            $row->ma_kasasi,
            $row->status_permohonan,
        ];
    }
}
