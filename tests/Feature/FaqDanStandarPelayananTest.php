<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\StandarPelayanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FaqDanStandarPelayananTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        Storage::fake('local');
    }

    private function userWithRole(string $role): User
    {
        return User::create([
            'name' => $role,
            'username' => str()->random(8),
            'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', $role)->value('id'),
        ]);
    }

    /** File nyata agar MIME dibaca dari isinya, bukan dari nama seperti UploadedFile::fake() */
    private function fileAsli(string $nama, string $isi): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'ult');
        file_put_contents($path, $isi);

        return new UploadedFile($path, $nama, null, null, true);
    }

    public function test_faq_bisa_teks_saja_gambar_saja_atau_keduanya(): void
    {
        $this->actingAs($this->userWithRole('SUPERADMIN'));

        $this->post(route('faq.store'), ['pertanyaan' => 'A', 'jawaban' => 'teks'])->assertSessionHasNoErrors();
        $this->post(route('faq.store'), ['pertanyaan' => 'B', 'gambar' => UploadedFile::fake()->image('b.png')])->assertSessionHasNoErrors();
        $this->post(route('faq.store'), ['pertanyaan' => 'C', 'jawaban' => 'teks', 'gambar' => UploadedFile::fake()->image('c.jpg')])->assertSessionHasNoErrors();
        $this->post(route('faq.store'), ['pertanyaan' => 'D'])->assertSessionHasErrors('jawaban');

        $this->assertSame(3, Faq::count());
        Storage::disk('local')->assertExists(Faq::where('pertanyaan', 'B')->value('gambar'));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_faq_menolak_file_bukan_gambar(): void
    {
        $this->actingAs($this->userWithRole('SUPERADMIN'))
            ->post(route('faq.store'), ['pertanyaan' => 'A', 'jawaban' => 'x', 'gambar' => $this->fileAsli('x.png', '<?php echo 1;')])
            ->assertSessionHasErrors('gambar');
    }

    public function test_gambar_faq_lama_terhapus_saat_diganti_dan_dihapus(): void
    {
        $this->actingAs($this->userWithRole('SUPERADMIN'));
        $this->post(route('faq.store'), ['pertanyaan' => 'A', 'gambar' => UploadedFile::fake()->image('a.png')]);
        $faq = Faq::first();
        $lama = $faq->gambar;

        // Menghapus gambar tanpa jawaban teks harus ditolak
        $this->put(route('faq.update', $faq), ['pertanyaan' => 'A', 'hapus_gambar' => 1])->assertSessionHasErrors('jawaban');

        $this->put(route('faq.update', $faq), ['pertanyaan' => 'A', 'gambar' => UploadedFile::fake()->image('b.png')])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($lama);

        $baru = $faq->refresh()->gambar;
        $this->delete(route('faq.destroy', $faq));
        Storage::disk('local')->assertMissing($baru);
        $this->assertSame(0, Faq::count());
    }

    public function test_faq_di_topbar_semua_halaman_dan_isinya_di_escape(): void
    {
        Faq::create(['pertanyaan' => '<script>alert(1)</script>', 'jawaban' => "<img src=x onerror=alert(1)>\nbaris"]);
        $this->actingAs($this->userWithRole('OPERATOR KEGIATAN'));

        // Halaman hanya berisi tombol dan modal, daftarnya dimuat saat dibuka
        foreach (['dashboard.index', 'profile.index'] as $halaman) {
            $html = $this->get(route($halaman))->assertOk()->assertSee('id="faqTopbar"', false)->assertDontSee('alert(1)')->getContent();
            $this->assertSame(1, substr_count($html, 'id="modalDetailFaq"'));
        }

        $this->get(route('dashboard.faq'))->assertOk()
            ->assertSee('Lihat detail')
            ->assertDontSee('<script>', false)
            ->assertDontSee('<img', false)
            ->assertSee("&amp;lt;img src=x onerror=alert(1)&amp;gt;&lt;br /&gt;\nbaris", false);
    }

    public function test_daftar_faq_kosong_dan_modal_tidak_ganda_di_halaman_kelola(): void
    {
        $this->actingAs($this->userWithRole('OPERATOR KEGIATAN'));
        $this->get(route('dashboard.faq'))->assertSee('Belum ada pertanyaan.')->assertDontSee('Tambah FAQ');

        $this->actingAs($this->userWithRole('SUPERADMIN'));
        $this->get(route('dashboard.faq'))->assertSee('Tambah FAQ');
        $this->assertSame(1, substr_count($this->get(route('faq.index'))->assertOk()->getContent(), 'id="modalDetailFaq"'));
    }

    public function test_tamu_yang_belum_login_ditolak(): void
    {
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard.faq'))->assertRedirect(route('login'));
        $this->get(route('standar-pelayanan.index'))->assertRedirect(route('login'));
    }

    public function test_standar_pelayanan_crud_dengan_file_opsional(): void
    {
        $this->actingAs($this->userWithRole('SUPERADMIN'));

        $this->get(route('standar-pelayanan.index'))->assertOk();
        $this->get(route('standar-pelayanan.create'))->assertOk();
        $this->post(route('standar-pelayanan.store'), ['nama' => 'Tanpa File'])->assertSessionHasNoErrors();
        $this->post(route('standar-pelayanan.store'), ['nama' => 'Tanpa File'])->assertSessionHasErrors('nama');
        $this->post(route('standar-pelayanan.store'), ['nama' => 'Dengan File', 'deskripsi' => "<b>Baris 1</b>\nBaris 2", 'file' => UploadedFile::fake()->create('panduan.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();

        $tanpa = StandarPelayanan::where('nama', 'Tanpa File')->first();
        $dengan = StandarPelayanan::where('nama', 'Dengan File')->first();

        $this->get(route('standar-pelayanan.lihat', $tanpa->id))->assertNotFound();
        $this->get(route('standar-pelayanan.unduh', $tanpa->id))->assertNotFound();
        $this->assertStringContainsString('inline', $this->get(route('standar-pelayanan.lihat', $dengan->id))->assertOk()->headers->get('content-disposition'));
        $this->get(route('standar-pelayanan.unduh', $dengan->id))->assertDownload('panduan.pdf');

        $rows = collect($this->getJson(route('standar-pelayanan.getData').'?draw=1&start=0&length=10')->assertOk()->json('data'))->keyBy('nama');
        $this->assertStringContainsString("{$dengan->id}/unduh", $rows['Dengan File']['action']);
        $this->assertStringNotContainsString('/unduh', $rows['Tanpa File']['action']);
        $this->assertStringContainsString('data-jenis="pdf"', $rows['Dengan File']['action']);
        $this->assertStringContainsString("{$dengan->id}/lihat", $rows['Dengan File']['action']);
        $this->assertStringContainsString('btn-detail-standar', $rows['Tanpa File']['action']);
        $this->assertStringNotContainsString('/lihat', $rows['Tanpa File']['action']);
        $this->assertArrayNotHasKey('path_file', $rows['Dengan File']);
        $this->assertSame("<b>Baris 1</b>\nBaris 2", $dengan->deskripsi);
        $this->assertStringNotContainsString('<b>', $rows['Dengan File']['deskripsi'].$rows['Dengan File']['action']);
        $this->assertSame('-', $rows['Tanpa File']['deskripsi']);
        $this->post(route('standar-pelayanan.store'), ['nama' => 'Panjang', 'deskripsi' => str_repeat('a', 5001)])->assertSessionHasErrors('deskripsi');

        // Update tanpa file baru mempertahankan dokumen, hapus_file membuangnya
        $path = $dengan->path_file;
        $this->get(route('standar-pelayanan.edit', $dengan->id))->assertOk()->assertSee('panduan.pdf');
        $this->put(route('standar-pelayanan.update', $dengan->id), ['nama' => 'Dengan File'])->assertSessionHasNoErrors();
        Storage::disk('local')->assertExists($path);
        $this->put(route('standar-pelayanan.update', $dengan->id), ['nama' => 'Dengan File', 'hapus_file' => 1]);
        Storage::disk('local')->assertMissing($path);
        $this->assertNull($dengan->refresh()->path_file);

        $this->delete(route('standar-pelayanan.destroy', $dengan->id))->assertSessionHas('success');
        $this->assertModelMissing($dengan);
    }

    public function test_dokumen_word_hanya_bisa_diunduh_dan_php_ditolak(): void
    {
        $this->actingAs($this->userWithRole('SUPERADMIN'));
        $standar = StandarPelayanan::create(['nama' => 'Word', 'nama_file' => 'a.docx', 'path_file' => 'dokumen-standar-pelayanan/a.docx']);
        Storage::disk('local')->put($standar->path_file, 'x');

        $this->get(route('standar-pelayanan.lihat', $standar->id))->assertNotFound();
        $this->get(route('standar-pelayanan.unduh', $standar->id))->assertOk();
        $this->post(route('standar-pelayanan.store'), ['nama' => 'Jahat', 'file' => $this->fileAsli('x.pdf', '<?php system(1);')])->assertSessionHasErrors('file');
    }

    public function test_role_baca_saja_tidak_bisa_mengubah_lewat_url_langsung(): void
    {
        $kabag = $this->userWithRole('KABAG');
        $this->actingAs($kabag)->get(route('standar-pelayanan.index'))->assertForbidden();

        foreach (['manage-standar-pelayanan', 'manage-faq'] as $group) {
            $id = Permissions::where('group_name', $group)->value('id');
            $kabag->roles->permissions()->syncWithoutDetaching([$id]);
            PermissionAccess::updateOrCreate(['roleid' => $kabag->roleid, 'permissionsid' => $id], ['can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false]);
        }
        $standar = StandarPelayanan::create(['nama' => 'A']);
        $faq = Faq::create(['pertanyaan' => 'A', 'jawaban' => 'A']);
        $this->actingAs($kabag->fresh());

        $this->get(route('standar-pelayanan.index'))->assertOk();
        $this->post(route('standar-pelayanan.store'), ['nama' => 'B'])->assertForbidden();
        $this->put(route('standar-pelayanan.update', $standar->id), ['nama' => 'B'])->assertForbidden();
        $this->delete(route('standar-pelayanan.destroy', $standar->id))->assertForbidden();
        $this->post(route('faq.store'), ['pertanyaan' => 'B', 'jawaban' => 'B'])->assertForbidden();
        $this->put(route('faq.update', $faq), ['pertanyaan' => 'B', 'jawaban' => 'B'])->assertForbidden();
        $this->delete(route('faq.destroy', $faq))->assertForbidden();
    }
}
