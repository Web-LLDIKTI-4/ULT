<?php

namespace Tests\Feature;

use App\Exports\PengaduanExport;
use App\Models\JenisLayanan;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\LayananULT;
use App\Models\LayananUltFilePenyelesaian;
use App\Models\Pengaduan;
use App\Models\PengaduanFilePenyelesaian;
use App\Models\PlatformPengaduan;
use App\Models\Role;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class BerkasPenyelesaianTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs($this->user('ADMIN PENGADUAN DAN ULT'));
    }

    private function user(string $role): User
    {
        return User::create([
            'name' => $role, 'username' => str()->random(8), 'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', $role)->value('id'),
        ]);
    }

    private function isiExport(PengaduanExport $export): string
    {
        $path = $export->toFile();
        $isi = file_get_contents($path);
        unlink($path);

        return $isi;
    }

    private function pdf(string $nama, string $isi): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, "%PDF-1.4 $isi");
    }

    private function payloadPengaduan(array $files = []): array
    {
        return [
            'platformid' => PlatformPengaduan::where('id', '!=', 5)->value('id'),
            'kategoritamuid' => KategoriTamu::value('id'),
            'klasifikasi_layanan' => [KlasifikasiLayanan::value('id')],
            'timkerjaid' => [TimKerja::value('id')],
            'identitas_pelapor' => 'Pelapor', 'identitas_pelapor_instagram' => 'pelapor', 'kategori_layanan_informasi' => 'Informasi', 'nama_instansi' => 'Umum',
            'statuspengaduanid' => 2, 'statustindaklanjutid' => StatusTindakLanjut::value('id'),
            'tanggal_pengaduan' => '2026-01-01', 'tanggal_tindaklanjut' => '2026-01-01', 'tanggal_penyelesaian_pengaduan' => '2026-01-02',
            'deskripsi_pengaduan' => 'x', 'deskripsi_tindaklanjut' => 'x',
            'sertakan_file_penyelesaian' => 'YA', 'file_penyelesaian_list' => $files,
        ];
    }

    private function payloadUlt(array $files): array
    {
        return [
            'jenislayananid' => JenisLayanan::where('id', '!=', 1)->value('id'), 'kategoritamuid' => KategoriTamu::value('id'),
            'pilihan_layanan' => ['klasifikasi:'.KlasifikasiLayanan::value('id')], 'tim_kerja' => [TimKerja::value('id')],
            'tanggal' => now()->format('Y-m-d\TH:i'), 'nama' => 'Budi', 'jenis_asal' => 'eksternal', 'asal' => 'PT Maju', 'deskripsi_layanan' => 'x',
            'statustindaklanjutid' => StatusTindakLanjut::value('id'), 'deskripsi_tindaklanjut' => 'x',
            'file_penyelesaian_list' => $files,
        ];
    }

    private function pengaduan(): Pengaduan
    {
        return Pengaduan::forceCreate([
            'userid' => auth()->id(), 'platformid' => PlatformPengaduan::value('id'), 'kategoritamuid' => KategoriTamu::value('id'),
            'statuspengaduanid' => StatusPengaduan::value('id'), 'statustindaklanjutid' => StatusTindakLanjut::value('id'),
            'tanggal_pengaduan' => '2026-01-01', 'identitas_pelapor' => 'P', 'nama_instansi' => 'U', 'deskripsi_pengaduan' => 'x',
        ]);
    }

    private function isi(TestResponse $response): string
    {
        return $response->assertOk()->baseResponse->getFile()->getContent();
    }

    public function test_file_bernama_sama_tidak_saling_menimpa_atau_ikut_terhapus(): void
    {
        foreach (['satu', 'dua'] as $isi) {
            $this->post(route('pengaduan.store'), $this->payloadPengaduan([$this->pdf('surat.pdf', $isi)]))->assertSessionHasNoErrors();
        }
        [$a, $b] = PengaduanFilePenyelesaian::orderBy('id')->get();

        $this->assertSame(['surat.pdf', 'surat.pdf'], [$a->nama_file, $b->nama_file]);
        $this->assertStringContainsString('satu', $this->isi($this->get(route('pengaduan.filePenyelesaian', $a->id))));
        $this->assertStringContainsString('dua', $this->isi($this->get(route('pengaduan.filePenyelesaian', $b->id))));

        // Hapus lewat form ubah, file milik data lain tetap ada
        $this->put(route('pengaduan.update', $a->pengaduanid), $this->payloadPengaduan() + ['delete_file_penyelesaian_ids' => [$a->id, $b->id]])->assertSessionHasNoErrors();
        $this->assertModelMissing($a);
        Storage::disk('public')->assertMissing($a->path_file);
        Storage::disk('public')->assertExists($b->path_file);

        $this->actingAs($this->user('OPERATOR LAYANAN INFORMASI'))->delete(route('pengaduan.destroy', $b->pengaduanid), ['alasan_hapus' => 'x']);
        $this->assertModelMissing($b);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_file_lama_yang_dipakai_bersama_baru_dihapus_setelah_tidak_dipakai(): void
    {
        Storage::disk('public')->put('dokumen-penyelesaian-pengaduan/surat.pdf', 'x');
        $kolom = ['nama_file' => 'surat.pdf', 'path_file' => 'dokumen-penyelesaian-pengaduan/surat.pdf', 'ukuran_file' => 1, 'tipe_file' => 'application/pdf'];
        $a = $this->pengaduan()->file_penyelesaian()->create($kolom);
        $b = $this->pengaduan()->file_penyelesaian()->create($kolom);

        $a->delete();
        Storage::disk('public')->assertExists($kolom['path_file']);
        $b->delete();
        Storage::disk('public')->assertMissing($kolom['path_file']);
    }

    public function test_file_ult_divalidasi_semua_dan_mengikuti_hak_akses(): void
    {
        $this->post(route('ult.store'), $this->payloadUlt([$this->pdf('a.pdf', 'x'), UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;')]))
            ->assertSessionHasErrors('file_penyelesaian_list.1');
        $this->assertSame(0, LayananULT::count());

        $this->post(route('ult.store'), $this->payloadUlt([$this->pdf('a.pdf', 'x'), UploadedFile::fake()->createWithContent('b.zip', "PK\x05\x06".str_repeat("\0", 18))]))->assertSessionHasNoErrors();
        [$pdf, $zip] = LayananUltFilePenyelesaian::orderBy('id')->get();

        foreach (['ult', 'penerimaan-berkas-ult'] as $prefix) {
            $url = route("$prefix.filePenyelesaian", $pdf->id);
            $this->actingAs($this->user('SUPERADMIN'));
            $this->assertStringStartsWith('inline', $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff')->headers->get('Content-Disposition'));
            $this->assertStringStartsWith('attachment', $this->get(route("$prefix.filePenyelesaian", $zip->id))->headers->get('Content-Disposition'));
            $this->get(route("$prefix.show", $pdf->layananultid))->assertOk()->assertDontSee('storage/dokumen-penyelesaian');

            $this->actingAs($this->user('OPERATOR KEGIATAN'))->get($url)->assertForbidden();
            auth()->logout();
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->actingAs($this->user('OPERATOR ULT'))->get(route('ult.edit', $pdf->layananultid))->assertOk()->assertDontSee('storage/dokumen-penyelesaian');
        $this->delete(route('ult.destroy', $pdf->layananultid), ['alasan_hapus' => 'x']);
        $this->assertSame(0, LayananULT::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    /** ZIP berisi Excel hasil export dan file pendukungnya */
    private function import(string $prefix, string $excel, array $files = []): TestResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'zip');
        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::OVERWRITE);
        $zip->addFromString('data.xlsx', $excel);
        foreach ($files as $nama => $isi) {
            $zip->addFromString("dokumen-penyelesaian-pengaduan/$nama", $isi);
        }
        $zip->close();

        return $this->postJson(route("$prefix.import"), ['file' => new UploadedFile($path, 'import.zip', 'application/zip', null, true)], ['X-Requested-With' => 'XMLHttpRequest']);
    }

    public function test_import_zip_menyimpan_file_terpisah_dan_membersihkan_bila_gagal(): void
    {
        // ZIP diekstrak langsung ke storage/app, jadi disk uji diarahkan ke sana
        $asli = storage_path();
        $sementara = sys_get_temp_dir().'/ult-'.uniqid();
        mkdir("$sementara/app", 0755, true);
        $this->app->useStoragePath($sementara);
        Storage::set('local', Storage::build(['driver' => 'local', 'root' => "$sementara/app"]));
        Storage::set('public', Storage::build(['driver' => 'local', 'root' => "$sementara/app/public"]));

        try {
            $this->post(route('pengaduan.store'), $this->payloadPengaduan([$this->pdf('surat.pdf', 'lama')]))->assertSessionHasNoErrors();
            $lama = PengaduanFilePenyelesaian::firstOrFail();

            // File dari ZIP disimpan terpisah, file lama tidak tertimpa
            $this->import('pengaduan', $this->isiExport(new PengaduanExport), ['surat.pdf' => '%PDF-1.4 baru'])->assertOk()->assertJson(['imported_count' => 1]);
            $baru = PengaduanFilePenyelesaian::latest('id')->first();
            $this->assertNotSame($lama->path_file, $baru->path_file);
            $this->assertStringContainsString('lama', Storage::disk('public')->get($lama->path_file));
            $this->assertStringContainsString('baru', Storage::disk('public')->get($baru->path_file));

            // Isi ZIP mengikuti format yang sama dengan form, jadi skrip tidak pernah masuk ke folder publik
            foreach (['<?php echo 1;', '<!DOCTYPE html><html><script>alert(1)</script></html>'] as $skrip) {
                $sebelum = Storage::disk('public')->allFiles();
                $this->import('pengaduan', $this->isiExport(new PengaduanExport(['ids' => (string) $lama->pengaduanid])), ['surat.pdf' => $skrip])->assertStatus(422)->assertSee('Format file');
                $this->assertSame($sebelum, Storage::disk('public')->allFiles());
            }

            // Nama ganda tanpa file di ZIP ditolak, bukan ditebak
            $this->import('pengaduan', $this->isiExport(new PengaduanExport))->assertStatus(422)->assertSee('Ada beberapa file bernama');
            $this->assertSame(2, Pengaduan::count());

            // Satu file tidak ada: import dibatalkan dan file yang sudah disalin ikut dibersihkan
            $baru->pengaduan->file_penyelesaian()->create(['nama_file' => 'hilang.pdf', 'path_file' => 'x', 'ukuran_file' => 1, 'tipe_file' => 'x']);
            $excel = $this->isiExport(new PengaduanExport);
            PengaduanFilePenyelesaian::where('nama_file', 'hilang.pdf')->delete();
            $sebelum = Storage::disk('public')->allFiles();
            $this->import('pengaduan', $excel, ['surat.pdf' => '%PDF-1.4 x'])->assertStatus(422)->assertSee('hilang.pdf');
            $this->assertSame($sebelum, Storage::disk('public')->allFiles());
            $this->assertSame(2, Pengaduan::count());
        } finally {
            $this->app->useStoragePath($asli);
            File::deleteDirectory($sementara);
        }
    }

    public function test_dashboard_menampilkan_semua_klasifikasi_tanpa_bertumpuk(): void
    {
        $layanan = LayananULT::forceCreate(['userid' => auth()->id(), 'kategoritamuid' => KategoriTamu::value('id'), 'jenislayananid' => JenisLayanan::value('id'), 'tanggal' => now(), 'nama' => 'T', 'asal' => 'U', 'dokumen' => 'TIDAK']);
        foreach (range(1, 40) as $i) {
            $layanan->klasifikasi_layanan()->attach(KlasifikasiLayanan::create(['nama_klasifikasi' => "Klasifikasi <b>$i</b>"]));
        }

        $html = $this->get(route('dashboard.index'))->assertOk()->assertSee('Tampilkan 25 lainnya')->assertDontSee('<b>40</b>', false)->getContent();
        $this->assertSame(40, substr_count($html, 'class="nama"'));
    }
}
