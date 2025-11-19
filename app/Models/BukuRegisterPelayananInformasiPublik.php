<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuRegisterPelayananInformasiPublik extends Model
{
    protected $table = 'buku_register_pelayanan_informasi_publik';

    protected $fillable = [
        'userid',
        'kategoriinformasiid',
        'nomor_register',
        'nama_pemohon',
        'asal_pemohon',
        'kontak_pemohon',
        'informasi_yang_diminta',
        'tujuan_permintaan_informasi',
        'waktu_permintaan_informasi',
        'waktu_dan_tanggapan_permohonan',
        'waktu_penyelesaian_permintaan_informasi',
        'waktu_penerimaan_keberatan',
        'alasan_pengajuan_keberatan',
        'waktu_pemberian_dan_tanggapan_dan_keberatan',
        'waktu_penyelesaian_keberatan',
        'komisi_informasi',
        'ptun_banding',
        'ma_kasasi',
        'status_permohonan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function kategori_informasi()
    {
        return $this->belongsTo(KategoriInformasi::class, 'kategoriinformasiid');
    }

    /**
     * Calculate working days between two dates (exclude Saturday and Sunday)
     */
    private function calculateWorkingDays($startDate, $endDate)
    {
        if (!$startDate || !$endDate) {
            return null;
        }

        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);

        if ($end->lt($start)) {
            return 0;
        }

        $workingDays = 0;
        while ($start->lte($end)) {
            // Skip Saturday (6) and Sunday (0)
            if ($start->dayOfWeek !== 0 && $start->dayOfWeek !== 6) {
                $workingDays++;
            }
            $start->addDay();
        }

        return $workingDays;
    }

    /**
     * Auto-calculate waktu_penyelesaian_permintaan_informasi
     * Based on working days from waktu_permintaan_informasi to waktu_dan_tanggapan_permohonan
     */
    public function getWaktuPenyelesaianPermintaanInformasiAttribute($value)
    {
        // If manually set, return the value
        if ($value !== null) {
            return $value;
        }

        // Auto-calculate from waktu_permintaan_informasi to waktu_dan_tanggapan_permohonan
        return $this->calculateWorkingDays(
            $this->attributes['waktu_permintaan_informasi'] ?? null,
            $this->attributes['waktu_dan_tanggapan_permohonan'] ?? null
        );
    }

    /**
     * Auto-calculate waktu_penyelesaian_keberatan
     * Based on working days from waktu_penerimaan_keberatan to waktu_pemberian_dan_tanggapan_dan_keberatan
     */
    public function getWaktuPenyelesaianKeberatanAttribute($value)
    {
        // If manually set, return the value
        if ($value !== null) {
            return $value;
        }

        // Auto-calculate from waktu_penerimaan_keberatan to waktu_pemberian_dan_tanggapan_dan_keberatan
        return $this->calculateWorkingDays(
            $this->attributes['waktu_penerimaan_keberatan'] ?? null,
            $this->attributes['waktu_pemberian_dan_tanggapan_dan_keberatan'] ?? null
        );
    }

    /**
     * Override save to auto-calculate penyelesaian fields before saving
     */
    public function save(array $options = [])
    {
        // Auto-calculate waktu_penyelesaian_permintaan_informasi if not set
        if (empty($this->attributes['waktu_penyelesaian_permintaan_informasi'])) {
            $days = $this->calculateWorkingDays(
                $this->attributes['waktu_permintaan_informasi'] ?? null,
                $this->attributes['waktu_dan_tanggapan_permohonan'] ?? null
            );
            if ($days !== null) {
                $this->attributes['waktu_penyelesaian_permintaan_informasi'] = $days;
            }
        }

        // Auto-calculate waktu_penyelesaian_keberatan if not set
        if (empty($this->attributes['waktu_penyelesaian_keberatan'])) {
            $days = $this->calculateWorkingDays(
                $this->attributes['waktu_penerimaan_keberatan'] ?? null,
                $this->attributes['waktu_pemberian_dan_tanggapan_dan_keberatan'] ?? null
            );
            if ($days !== null) {
                $this->attributes['waktu_penyelesaian_keberatan'] = $days;
            }
        }

        return parent::save($options);
    }
}
