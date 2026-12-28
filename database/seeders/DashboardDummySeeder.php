<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Data contoh untuk melihat grafik dashboard selama satu tahun berjalan.
 * Buat: php artisan db:seed --class=DashboardDummySeeder
 * Hapus: php artisan db:seed --class=HapusDashboardDummySeeder
 */
class DashboardDummySeeder extends Seeder
{
    /** Penanda di kolom nama, dipakai untuk mengenali dan menghapus data contoh */
    private const PENANDA = '[DUMMY] ';

    /** Tabel => kolom yang berisi penanda. Tabel turunannya ikut terhapus lewat cascade. */
    private const KOLOM_PENANDA = [
        'layanan_ult' => 'nama',
        'pengaduan' => 'identitas_pelapor',
        'rekapitulasi_audiensi' => 'nama_tamu',
        'buku_register_pelayanan_informasi_publik' => 'nama_pemohon',
        'penerimaan_berkas_non_ult' => 'nama_pengirim',
        'jadwal_kegiatan' => 'nama_kegiatan',
    ];

    private const MASTER = ['jenis_layanan', 'kategori_tamu', 'klasifikasi_layanan', 'tim_kerja', 'platform_pengaduan', 'status_pengaduan', 'status_tindaklanjut', 'kategori_informasi', 'pj_kegiatan'];

    private const ORANG = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gilang', 'Hana', 'Indra', 'Joko'];

    private const INSTANSI = ['Universitas Contoh', 'Politeknik Contoh', 'STIKES Contoh', 'Masyarakat Umum', 'Dinas Contoh'];

    private Randomizer $acak;

    /** @var array<string, array<int, int>> id master per tabel */
    private array $master = [];

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Data contoh tidak boleh dibuat di production.');

            return;
        }

        foreach (self::MASTER as $tabel) {
            $this->master[$tabel] = DB::table($tabel)->orderBy('id')->pluck('id')->all();

            if (! $this->master[$tabel]) {
                $this->command?->error("Tabel $tabel masih kosong, jalankan dulu: php artisan db:seed");

                return;
            }
        }

        // Seed tetap agar hasilnya sama setiap dijalankan
        $this->acak = new Randomizer(new Mt19937(14));

        DB::transaction(function () {
            self::hapus();
            $this->layananUlt();
            $this->pengaduan();
            $this->rekapitulasiAudiensi();
            $this->bukuRegister();
            $this->berkasNonUlt();
            $this->jadwalKegiatan();
        });

        foreach (self::KOLOM_PENANDA as $tabel => $kolom) {
            $this->command?->info("$tabel: ".DB::table($tabel)->where($kolom, 'like', self::PENANDA.'%')->count().' data contoh');
        }
    }

    /** @return int jumlah data yang dihapus */
    public static function hapus(): int
    {
        return DB::transaction(fn () => collect(self::KOLOM_PENANDA)
            ->map(fn ($kolom, $tabel) => DB::table($tabel)->where($kolom, 'like', self::PENANDA.'%')->delete())
            ->sum());
    }

    private function layananUlt(): void
    {
        $this->perBulan('manage-ult', 20, 45, function (Carbon $waktu, int $userId) {
            $berkas = $this->peluang(40);
            $diterima = $berkas && $this->peluang(70);

            $id = DB::table('layanan_ult')->insertGetId([
                'userid' => $userId,
                'kategoritamuid' => $this->pilih('kategori_tamu'),
                'jenislayananid' => $this->pilih('jenis_layanan'),
                'statustindaklanjutid' => $this->pilih('status_tindaklanjut'),
                'tanggal' => $waktu,
                'nama' => $this->orang(),
                'jenis_asal' => 'eksternal',
                'asal' => $this->dari(self::INSTANSI),
                'dokumen' => $berkas ? 'YA' : 'TIDAK',
                'status_penerimaan_berkas' => $diterima ? 'Sudah Diterima' : 'Belum Diterima',
                'tanggal_diterima' => $diterima ? $waktu : null,
                'deskripsi_layanan' => 'Data contoh untuk grafik dashboard.',
                'deskripsi_tindaklanjut' => 'Data contoh.',
            ] + $this->stempel($waktu));

            if ($berkas) {
                DB::table('tanda_terima')->insert([
                    'layananultid' => $id,
                    'nama_berkas' => 'Berkas Contoh',
                    'jumlah_berkas' => $this->acak->getInt(1, 5),
                    'lampiran' => '-',
                    'kelengkapan' => 'Lengkap',
                ] + $this->stempel($waktu));
            }

            $this->hubungkan('layanan_ult', 'layananultid', $id, $waktu);
        });
    }

    private function pengaduan(): void
    {
        $this->perBulan('manage-pengaduan', 15, 35, function (Carbon $waktu, int $userId) {
            $id = DB::table('pengaduan')->insertGetId([
                'userid' => $userId,
                'platformid' => $this->pilih('platform_pengaduan'),
                'kategoritamuid' => $this->pilih('kategori_tamu'),
                'statuspengaduanid' => $this->pilih('status_pengaduan'),
                'statustindaklanjutid' => $this->pilih('status_tindaklanjut'),
                'kategori_layanan_informasi' => 'Informasi',
                'tanggal_pengaduan' => $waktu,
                'tanggal_tindaklanjut' => $waktu,
                'identitas_pelapor' => $this->orang(),
                'nama_instansi' => $this->dari(self::INSTANSI),
                'deskripsi_pengaduan' => 'Data contoh untuk grafik dashboard.',
                'deskripsi_tindaklanjut' => 'Data contoh.',
            ] + $this->stempel($waktu));

            $this->hubungkan('pengaduan', 'pengaduanid', $id, $waktu);
        });
    }

    private function rekapitulasiAudiensi(): void
    {
        $this->perBulan('manage-rekapitulasi-audiensi', 3, 12, fn (Carbon $waktu, int $userId) => DB::table('rekapitulasi_audiensi')->insert([
            'userid' => $userId,
            'nama_tamu' => $this->orang(),
            'asal_tamu' => $this->dari(self::INSTANSI),
            'kontak' => '-',
            'tanggal_audiensi' => $waktu,
            'perihal' => 'Data contoh',
        ] + $this->stempel($waktu)));
    }

    private function bukuRegister(): void
    {
        $nomor = 0;
        $this->perBulan('manage-buku-register-pelayanan-informasi-publik', 5, 15, function (Carbon $waktu, int $userId) use (&$nomor) {
            DB::table('buku_register_pelayanan_informasi_publik')->insert([
                'userid' => $userId,
                'status_permohonan' => $this->peluang(75) ? 'Disetujui' : 'Ditolak',
                'kategoriinformasiid' => $this->pilih('kategori_informasi'),
                'nomor_register' => sprintf('DUMMY-%04d', ++$nomor),
                'nama_pemohon' => $this->orang(),
                'asal_pemohon' => $this->dari(self::INSTANSI),
                'kontak_pemohon' => '-',
                'informasi_yang_diminta' => 'Data contoh untuk grafik dashboard.',
                'tujuan_permintaan_informasi' => 'Data contoh',
                'waktu_permintaan_informasi' => $waktu,
                'waktu_dan_tanggapan_permohonan' => $waktu->copy()->addDays(3),
                'waktu_penyelesaian_permintaan_informasi' => '3',
            ] + $this->stempel($waktu));
        });
    }

    private function berkasNonUlt(): void
    {
        $this->perBulan('manage-penerimaan-berkas-non-ult', 8, 25, function (Carbon $waktu, int $userId) {
            $diterima = $this->peluang(80);

            DB::table('penerimaan_berkas_non_ult')->insert([
                'userid' => $userId,
                'nama_pengirim' => $this->orang(),
                'asal_pengirim' => $this->dari(self::INSTANSI),
                'tanggal_surat_masuk' => $waktu,
                'nama_berkas' => 'Berkas Contoh',
                'tanda_tangan' => '',
                'status_penerimaan_berkas' => $diterima ? 'Sudah Diterima' : 'Belum Diterima',
                'tanggal_diterima' => $diterima ? $waktu : null,
            ] + $this->stempel($waktu));
        });
    }

    private function jadwalKegiatan(): void
    {
        $this->perBulan('manage-jadwal-kegiatan', 4, 14, fn (Carbon $waktu, int $userId) => DB::table('jadwal_kegiatan')->insert([
            'userid' => $userId,
            'pjkegiatanid' => $this->pilih('pj_kegiatan'),
            'tanggal' => $waktu,
            'nama_kegiatan' => self::PENANDA.'Rapat Koordinasi',
            'lokasi' => 'Ruang Contoh',
            'keterangan' => 'Data contoh',
        ] + $this->stempel($waktu)));
    }

    /** Jalankan $buat beberapa kali untuk setiap bulan, atas nama petugas menu tersebut */
    private function perBulan(string $menu, int $min, int $maks, callable $buat): void
    {
        $petugas = $this->petugas($menu);

        foreach (range(1, 12) as $bulan) {
            foreach (range(1, $this->acak->getInt($min, $maks)) as $_) {
                $waktu = Carbon::create(now()->year, $bulan, $this->acak->getInt(1, 28), $this->acak->getInt(8, 15), $this->acak->getInt(0, 59));
                $buat($waktu, $this->dari($petugas));
            }
        }
    }

    /** Pengguna yang boleh menambah data di menu itu, atau Superadmin bila belum ada */
    private function petugas(string $menu): array
    {
        $id = User::whereIn('roleid', DB::table('permission_accesses')
            ->join('permissions', 'permissions.id', '=', 'permission_accesses.permissionsid')
            ->where('permissions.group_name', $menu)
            ->where('can_create', true)
            ->select('roleid'))->orderBy('id')->pluck('id')->all();

        return $id ?: [User::where('roleid', User::ROLE_SUPERADMIN)->orderBy('id')->firstOrFail()->id];
    }

    private function hubungkan(string $tabel, string $kolom, int $id, Carbon $waktu): void
    {
        DB::table("{$tabel}_klasifikasi_layanan")->insert([$kolom => $id, 'klasifikasilayananid' => $this->pilih('klasifikasi_layanan')] + $this->stempel($waktu));
        DB::table("{$tabel}_tim_kerja")->insert([$kolom => $id, 'timkerjaid' => $this->pilih('tim_kerja')] + $this->stempel($waktu));
    }

    private function stempel(Carbon $waktu): array
    {
        return ['created_at' => $waktu, 'updated_at' => $waktu];
    }

    private function orang(): string
    {
        return self::PENANDA.$this->dari(self::ORANG);
    }

    /** Id master, yang urutannya di depan lebih sering terpilih agar grafiknya bervariasi */
    private function pilih(string $tabel): int
    {
        $terakhir = count($this->master[$tabel]) - 1;

        return $this->master[$tabel][min($this->acak->getInt(0, $terakhir), $this->acak->getInt(0, $terakhir))];
    }

    private function dari(array $pilihan): mixed
    {
        return $pilihan[$this->acak->getInt(0, count($pilihan) - 1)];
    }

    private function peluang(int $persen): bool
    {
        return $this->acak->getInt(1, 100) <= $persen;
    }
}
