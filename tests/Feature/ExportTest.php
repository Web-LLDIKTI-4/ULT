<?php

namespace Tests\Feature;

use App\Exports\BukuRegisterExport;
use App\Exports\JadwalKegiatanPimpinanExport;
use App\Exports\PanduanExport;
use App\Exports\PengaduanExport;
use App\Exports\PengajuanExport;
use App\Exports\RekapitulasiAudiensiExport;
use App\Exports\StreamedExport;
use App\Imports\PengaduanImport;
use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\JadwalKegiatanPimpinan;
use App\Models\KategoriInformasi;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\Panduan;
use App\Models\Pengaduan;
use App\Models\PengajuanAudiensi;
use App\Models\PlatformPengaduan;
use App\Models\RekapitulasiAudiensi;
use App\Models\Role;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private int $userId;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::create([
            'name' => 'Petugas', 'username' => 'petugas', 'email' => 'petugas@example.test', 'password' => 'password',
            'phone' => '0800000000', 'roleid' => Role::where('jenis_role', 'ADMIN PENGADUAN DAN ULT')->value('id'),
        ]);
        $this->userId = $user->id;
        $this->actingAs($user);
    }

    private function pengaduan(array $data = []): Pengaduan
    {
        return Pengaduan::forceCreate($data + [
            'userid' => $this->userId, 'platformid' => PlatformPengaduan::value('id'), 'kategoritamuid' => KategoriTamu::value('id'),
            'statuspengaduanid' => StatusPengaduan::value('id'), 'statustindaklanjutid' => StatusTindakLanjut::value('id'),
            'kategori_layanan_informasi' => 'Informasi', 'tanggal_pengaduan' => now()->toDateString(), 'tanggal_tindaklanjut' => now()->toDateString(),
            'identitas_pelapor' => 'Pelapor', 'nama_instansi' => 'Umum', 'deskripsi_pengaduan' => 'x', 'deskripsi_tindaklanjut' => 'x',
        ]);
    }

    private function baca(StreamedExport $export): array
    {
        $path = $export->toFile();
        $workbook = IOFactory::createReader('Xlsx')->load($path);
        unlink($path);
        $sheet = $workbook->getActiveSheet();
        $this->assertFalse($sheet->getCell('B2')->isFormula());
        $baris = array_map(fn ($r) => array_map('strval', $r), $sheet->toArray(null, false, false));
        $workbook->disconnectWorksheets();

        return $baris;
    }

    /** Lebih dari satu tahap baca: semua baris ikut sekali, nomor berurutan, "=" tetap teks */
    public function test_semua_export_bertahap_lengkap_dan_tanpa_rumus(): void
    {
        $user = ['userid' => $this->userId];
        $tanggal = '2026-01-01';

        $daftar = [
            [new PengaduanExport, $this->pengaduan(['kategori_layanan_informasi' => '=1+1'])],
            [new BukuRegisterExport, BukuRegisterPelayananInformasiPublik::forceCreate($user + ['kategoriinformasiid' => KategoriInformasi::value('id'), 'nomor_register' => '=1+1', 'nama_pemohon' => 'A', 'asal_pemohon' => 'B', 'kontak_pemohon' => 'C', 'informasi_yang_diminta' => 'D', 'tujuan_permintaan_informasi' => 'E', 'waktu_permintaan_informasi' => $tanggal, 'waktu_dan_tanggapan_permohonan' => $tanggal])],
            [new RekapitulasiAudiensiExport, RekapitulasiAudiensi::forceCreate($user + ['nama_tamu' => 'A', 'asal_tamu' => 'B', 'kontak' => 'C', 'tanggal_audiensi' => $tanggal])],
            [new PengajuanExport, PengajuanAudiensi::forceCreate($user + ['tanggal' => $tanggal, 'perihal' => 'A', 'deskripsi' => 'B', 'status' => 'pending', 'pelaksanaan' => 'luring'])],
            [new JadwalKegiatanPimpinanExport, JadwalKegiatanPimpinan::forceCreate($user + ['tanggal_mulai_acara' => $tanggal, 'nama_kegiatan' => '=1+1'])],
            [new PanduanExport, Panduan::forceCreate(['judul' => '=1+1', 'deskripsi' => 'A'])],
        ];

        foreach ($daftar as [$export, $contoh]) {
            $nama = $export::class;
            $dasar = collect($contoh->getAttributes())->except('id')->all();
            DB::table($contoh->getTable())->insert(array_fill(0, 500, $dasar));

            $baris = $this->baca($export);
            $this->assertSame('No', $baris[0][0], $nama);
            $this->assertSame(array_map('strval', range(1, 501)), array_column(array_slice($baris, 1), 0), $nama);
            $this->assertCount(501, $export->collection()->pluck('id')->unique(), $nama);
        }
    }

    /** Nomor telepon dulu tersimpan dengan tanda kutip setelah export lalu import */
    public function test_nomor_telepon_pengaduan_utuh_setelah_export_dan_import(): void
    {
        $pengaduan = $this->pengaduan(['identitas_pelapor' => '081234567890']);
        $pengaduan->klasifikasi_layanan()->attach(KlasifikasiLayanan::value('id'));
        $pengaduan->tim_kerja()->attach(TimKerja::value('id'));

        $path = (new PengaduanExport)->toFile();
        Excel::import(new PengaduanImport($this->userId), $path, null, \Maatwebsite\Excel\Excel::XLSX);
        unlink($path);

        $this->assertSame(['081234567890', '081234567890'], Pengaduan::pluck('identitas_pelapor')->all());
    }

    public function test_semua_halaman_export_menghasilkan_unduhan(): void
    {
        // Hak akses tiap menu sudah diuji di HakAksesTest
        $this->withoutMiddleware();

        foreach (['ult', 'pengaduan', 'buku-register-pelayanan-informasi-publik', 'rekapitulasi-audiensi', 'pengajuan', 'jadwal-kegiatan-pimpinan', 'panduan'] as $menu) {
            $unduhan = $this->get(route("$menu.export"))->assertOk()->assertDownload();
            $file = $unduhan->baseResponse->getFile()->getPathname();
            $this->assertSame('PK', file_get_contents($file, false, null, 0, 2), $menu);
            unlink($file);
        }
    }
}
