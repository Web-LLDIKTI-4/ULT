<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'id',
        'userid',
        'platformid',
        'kategoritamuid',
        'statuspengaduanid',
        'statustindaklanjutid',
        'tanggal_pengaduan',
        'identitas_pelapor',
        'nama_instansi',
        'nomor_agenda',
        'tanggal_penyelesaian_pengaduan',
        'tanggal_tindaklanjut',
        'bukti_dokumen_tindaklanjut',
        'deskripsi_tindaklanjut',
        'deskripsi_pengaduan',
    ];

    protected $casts = [
        'tanggal_pengaduan' => 'date',
        'tanggal_penyelesaian_pengaduan' => 'date',
        'tanggal_tindaklanjut' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'userid');
    }

    public function platform_pengaduan(): BelongsTo {
        return $this->belongsTo(PlatformPengaduan::class, 'platformid');
    }

    public function kategori_tamu(): BelongsTo {
        return $this->belongsTo(KategoriTamu::class, 'kategoritamuid');
    }

    /**
     * Many-to-Many relationship with KlasifikasiLayanan
     */
    public function klasifikasi_layanan(): BelongsToMany {
        return $this->belongsToMany(
            KlasifikasiLayanan::class, 
            'pengaduan_klasifikasi_layanan', 
            'pengaduanid', 
            'klasifikasilayananid'
        )->withTimestamps();
    }

    /**
     * Many-to-Many relationship with TimKerja
     */
    public function tim_kerja(): BelongsToMany {
        return $this->belongsToMany(
            TimKerja::class, 
            'pengaduan_tim_kerja', 
            'pengaduanid', 
            'timkerjaid'
        )->withTimestamps();
    }

    public function status_tindak_lanjut(): BelongsTo {
        return $this->belongsTo(StatusTindakLanjut::class, 'statustindaklanjutid');
    }

    public function status_pengaduan(): BelongsTo {
        return $this->belongsTo(StatusPengaduan::class, 'statuspengaduanid');
    }

    public function log_pengaduan(): HasMany {
        return $this->hasMany(LogPengaduan::class, 'pengaduanid');
    }

    public function bukti_tindaklanjut(): HasMany {
        return $this->hasMany(BuktiTindakLanjut::class, 'pengaduanid');
    }

    /**
     * Relationship to PengaduanFilePenyelesaian
     */
    public function file_penyelesaian(): HasMany {
        return $this->hasMany(PengaduanFilePenyelesaian::class, 'pengaduanid');
    }

    /**
     * Relationship to PengaduanKlasifikasiLayanan pivot
     */
    public function pengaduan_klasifikasi_layanan(): HasMany {
        return $this->hasMany(PengaduanKlasifikasiLayanan::class, 'pengaduanid');
    }

    /**
     * Relationship to PengaduanTimKerja pivot
     */
    public function pengaduan_tim_kerja(): HasMany {
        return $this->hasMany(PengaduanTimKerja::class, 'pengaduanid');
    }

    /**
     * Get all klasifikasi layanan names as string
     */
    public function getKlasifikasiLayananNamesAttribute(): string {
        return $this->klasifikasi_layanan->pluck('nama_klasifikasi')->join(', ');
    }

    /**
     * Get all tim kerja names as string
     */
    public function getTimKerjaNamesAttribute(): string {
        return $this->tim_kerja->pluck('nama_tim')->join(', ');
    }
}
