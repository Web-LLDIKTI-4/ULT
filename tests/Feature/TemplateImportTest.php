<?php

namespace Tests\Feature;

use App\Imports\KontakPimpinanPTImport;
use App\Imports\PengaduanImport;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\KontakPimpinanPT;
use App\Models\Pengaduan;
use App\Models\PlatformPengaduan;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class TemplateImportTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::firstOrFail());
    }

    /** Template pengaduan asli yang barisnya diganti data valid, dikembalikan sebagai path file */
    private function isiTemplatePengaduan(array $tambahan = []): string
    {
        $data = $tambahan + [
            'Kategori Layanan Informasi' => 'Konsultasi',
            'Identitas Pelapor' => 'Pelapor Contoh',
            'Asal' => 'Instansi Contoh',
            'Nomor Agenda' => '24/SK/2025',
            'Platform' => PlatformPengaduan::value('nama_platform'),
            'Kategori Tamu' => KategoriTamu::value('nama_kategori'),
            'Klasifikasi Layanan' => KlasifikasiLayanan::value('nama_klasifikasi'),
            'PIC Tim Kerja' => TimKerja::value('nama_tim'),
            'Status Layanan Informasi' => StatusPengaduan::value('nama_status_pengaduan'),
            'Status Tindak Lanjut' => StatusTindakLanjut::value('nama_status_tindaklanjut'),
            'Deskripsi Layanan Informasi' => 'Uji template',
            'Tanggal Layanan Informasi' => '24-10-2025',
            'Tanggal Penyelesaian Pengaduan' => '25-10-2025',
        ];

        // Header diambil dari template asli, hanya isinya yang diganti
        $buku = IOFactory::load(public_path('templates/template_layanan-informasi-publik.xlsx'));
        $sheet = $buku->getActiveSheet();
        $header = array_filter($sheet->toArray()[0]);
        $this->assertSame([], array_diff(array_keys($data), $header));
        $sheet->removeRow(2, $sheet->getHighestRow());
        $sheet->fromArray(array_map(fn ($kolom) => $data[$kolom] ?? null, $header), null, 'A2');

        $path = tempnam(sys_get_temp_dir(), 'tpl').'.xlsx';
        IOFactory::createWriter($buku, 'Xlsx')->save($path);

        return $path;
    }

    public function test_kolom_template_pengaduan_terbaca_termasuk_tanggal_penyelesaian(): void
    {
        $path = $this->isiTemplatePengaduan();

        try {
            Excel::import(new PengaduanImport(auth()->id()), $path);
        } finally {
            @unlink($path);
        }

        $pengaduan = Pengaduan::where('deskripsi_pengaduan', 'Uji template')->firstOrFail();
        $this->assertStringStartsWith('2025-10-24', (string) $pengaduan->getRawOriginal('tanggal_pengaduan'));
        $this->assertStringStartsWith('2025-10-25', (string) $pengaduan->getRawOriginal('tanggal_penyelesaian_pengaduan'));
    }

    public function test_template_zip_pengaduan_bisa_diimpor_beserta_dokumennya(): void
    {
        $nama = 'template_layanan-informasi-publik';
        $excel = $this->isiTemplatePengaduan(['File Penyelesaian Layanan Informasi' => 'surat.pdf']);
        $path = tempnam(sys_get_temp_dir(), 'zip');
        copy(public_path("templates/$nama.zip"), $path);

        $zip = new \ZipArchive;
        $zip->open($path);
        // Excel di ZIP harus selalu sama dengan template yang diunduh terpisah
        $this->assertSame(file_get_contents(public_path("templates/$nama.xlsx")), $zip->getFromName("$nama/$nama.xlsx"));
        $this->assertNotFalse($zip->locateName("$nama/dokumen-penyelesaian-pengaduan/"));
        $zip->addFile($excel, "$nama/$nama.xlsx");
        $zip->addFromString("$nama/dokumen-penyelesaian-pengaduan/surat.pdf", '%PDF-1.4 uji');
        $zip->close();

        // ZIP diekstrak langsung ke storage/app, jadi disk uji diarahkan ke sana
        $asli = storage_path();
        $sementara = sys_get_temp_dir().'/ult-'.uniqid();
        mkdir("$sementara/app", 0755, true);
        $this->app->useStoragePath($sementara);
        Storage::set('local', Storage::build(['driver' => 'local', 'root' => "$sementara/app"]));
        Storage::set('public', Storage::build(['driver' => 'local', 'root' => "$sementara/app/public"]));

        try {
            $this->actingAs(User::whereRelation('roles', 'jenis_role', 'ADMIN PENGADUAN DAN ULT')->firstOrFail())
                ->postJson(route('pengaduan.import'), ['file' => new UploadedFile($path, "$nama.zip", 'application/zip', null, true)], ['X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk()->assertJson(['success' => true, 'imported_count' => 1]);

            $file = Pengaduan::where('deskripsi_pengaduan', 'Uji template')->firstOrFail()->file_penyelesaian()->sole();
            $this->assertSame('surat.pdf', $file->nama_file);
            Storage::disk('public')->assertExists($file->path_file);
        } finally {
            $this->app->useStoragePath($asli);
            File::deleteDirectory($sementara);
            @unlink($excel);
        }
    }

    public function test_halaman_import_menautkan_template_yang_ada(): void
    {
        foreach (['xlsx', 'zip'] as $format) {
            $this->assertStringContainsString("template_layanan-informasi-publik.$format", file_get_contents(resource_path('views/pengaduan/index.blade.php')));
            $this->assertFileExists(public_path("templates/template_layanan-informasi-publik.$format"));
        }
    }

    public function test_template_kontak_berisi_data_contoh_dan_bisa_diimpor(): void
    {
        $sebelum = KontakPimpinanPT::count();
        Excel::import(new KontakPimpinanPTImport(auth()->id()), public_path('templates/template-kontak-pimpinan-pt.xlsx'));

        $this->assertSame($sebelum + 1, KontakPimpinanPT::count());
        $this->assertDatabaseHas('kontak_pimpinan_pt', [
            'nama_pimpinan' => 'Nama Pimpinan Contoh', 'kontak' => '6281234567890', 'kontak_humas_pic' => '6281234567891',
        ]);
    }
}
