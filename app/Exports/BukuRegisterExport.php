<?php

namespace App\Exports;

use Illuminate\Contracts\Auth\Authenticatable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BukuRegisterExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected Authenticatable $user;

    protected array $filters;

    public function __construct(Authenticatable $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = collect($filters)
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->reject(fn ($v) => $v === null || $v === '')
            ->toArray();
    }

    public function collection()
    {
        $query = \App\Models\BukuRegisterPelayananInformasiPublik::query();
        // Filter jika ada
        if (! empty($this->filters['query'])) {
            $search = $this->filters['query'];
            $query->where(function ($q) use ($search) {
                $q->where('nomor_register', 'like', "%$search%")
                    ->orWhere('nama_pemohon', 'like', "%$search%")
                    ->orWhere('alamat_pemohon', 'like', "%$search%")
                    ->orWhere('kontak_pemohon', 'like', "%$search%")
                    ->orwhere('kategoriinformasiid', 'like', "%$search%")
                    ->orWhere('informasi_yang_diminta', 'like', "%$search%")
                    ->orWhere('tujuan_permintaan_informasi', 'like', "%$search%")
                    ->orWhere('komisi_informasi', 'like', "%$search%")
                    ->orWhere('ptun_banding', 'like', "%$search%")
                    ->orWhere('ma_kasasi', 'like', "%$search%");
            });
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Register',
            'Nama Pemohon',
            'Alamat Pemohon',
            'Kontak Pemohon',
            'Kategori Informasi',
            'Informasi yang Diminta',
            'Tujuan Permintaan Informasi',
            'Tanggal Permintaan Informasi',
            'Tanggal Tanggapan Permohonan',
            'Tanggal Penerimaan Keberatan',
            'Alasan Pengajuan Keberatan',
            'Tanggal Pemberian dan Tanggapan',
            'Komisi Informasi',
            'PTUN (Banding)',
            'MA (Kasasi)',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->nomor_register,
            $row->nama_pemohon,
            $row->alamat_pemohon,
            $row->kontak_pemohon,
            $row->kategori_informasi->nama_kategori_informasi ?? '',
            $row->informasi_yang_diminta,
            $row->tujuan_permintaan_informasi,
            $row->tanggal_permintaan_informasi,
            $row->tanggal_tanggapan_permohonan,
            $row->tanggal_penerimaan_keberatan,
            $row->alasan_pengajuan_keberatan,
            $row->tanggal_pemberian_dan_tanggapan,
            $row->komisi_informasi,
            $row->ptun_banding,
            $row->ma_kasasi,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header: bold, center, background color
        $headerRange = 'A1:P1';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD700'); // Gold background

        // Kolom nomor rata tengah
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A2:A'.$lastRow)->getAlignment()->setHorizontal('center');

        return [
            $headerRange => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFD700'],
                ],
            ],
        ];
    }
}
