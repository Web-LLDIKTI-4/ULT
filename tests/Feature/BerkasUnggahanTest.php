<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\JenisLayanan;
use App\Models\KategoriTamu;
use App\Models\LayananULT;
use App\Models\Panduan;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\Settings;
use App\Models\TandaTerima;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Panduan, foto profil, dokumen FAQ, dan cap stempel */
class BerkasUnggahanTest extends TestCase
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

    private function user(string $role): User
    {
        return User::create([
            'name' => $role, 'username' => str()->random(8), 'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => (string) random_int(1000000000, 9999999999),
            'roleid' => Role::where('jenis_role', $role)->value('id'),
        ]);
    }

    private function assertTamuDitolak(string $url): void
    {
        auth()->logout();
        $this->get($url)->assertRedirect(route('login'));
    }

    public function test_panduan_bernama_sama_tidak_saling_menimpa(): void
    {
        $this->actingAs($admin = $this->user('SUPERADMIN'));
        foreach (['satu', 'dua'] as $isi) {
            $this->post(route('panduan.store'), ['judul' => $isi, 'deskripsi' => 'x', 'file' => UploadedFile::fake()->createWithContent('panduan.pdf', "%PDF-1.4 $isi")])->assertSessionHasNoErrors();
        }
        [$a, $b] = Panduan::orderBy('id')->get();
        $isi = fn ($panduan) => $this->get(route('panduan.file', $panduan->id))->assertOk()->baseResponse->getFile()->getContent();
        $this->assertStringContainsString('satu', $isi($a));
        $this->assertStringContainsString('dua', $isi($b));

        // Diganti Word: hanya bisa diunduh, tanpa pratinjau
        $this->put(route('panduan.update', $a->id), ['judul' => 'a', 'deskripsi' => 'x', 'file' => UploadedFile::fake()->create('a.docx', 5, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($a->path_file);
        $this->assertStringStartsWith('attachment', $this->get(route('panduan.file', $a->id))->headers->get('Content-Disposition'));
        $this->get(route('panduan.show', $a->id))->assertOk()->assertDontSee('src="'.route('panduan.file', $a->id), false);
        $this->get(route('panduan.show', $b->id))->assertOk()->assertSee('src="'.route('panduan.file', $b->id), false)->assertDontSee('storage/dokumen-panduan');

        $this->put(route('panduan.update', $a->id), ['judul' => 'a', 'deskripsi' => 'x', 'hapus_file' => 1])->assertSessionHasNoErrors();
        $this->assertNull($a->fresh()->path_file);
        $this->get(route('panduan.file', $a->id))->assertNotFound();

        $this->actingAs($this->user('OPERATOR ULT'))->get(route('panduan.file', $b->id))->assertForbidden();
        $this->assertTamuDitolak(route('panduan.file', $b->id));

        $this->actingAs($admin)->delete(route('panduan.destroy', $b->id));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_foto_profil_hanya_untuk_yang_berhak(): void
    {
        $user = $this->user('OPERATOR ULT');
        $simpan = fn ($foto) => $this->actingAs($user)->put(route('profile.update', $user->id), $user->only('name', 'email', 'username', 'phone') + ['foto' => $foto])->assertSessionHasNoErrors();

        $this->assertNull($user->fotoUrl());
        $simpan(UploadedFile::fake()->image('saya.png'));
        $lama = $user->refresh()->fotoPath();
        $url = $user->fotoUrl();
        $this->get(route('profile.index'))->assertOk()->assertSee($url)->assertDontSee('storage/foto_profiles');
        $cache = $this->get($url)->assertOk()->headers->get('Cache-Control');
        $this->assertStringContainsString('private', $cache);
        $this->assertStringNotContainsString('public', $cache);

        // SVG dan ekstensi palsu bisa memuat skrip, jadi ditolak
        $gambar = UploadedFile::fake()->image('a.png')->getContent();
        foreach (['x.svg' => '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>', 'x.html' => $gambar] as $nama => $isi) {
            $this->put(route('profile.update', $user->id), $user->only('name', 'email', 'username', 'phone') + ['foto' => UploadedFile::fake()->createWithContent($nama, $isi)])->assertSessionHasErrors('foto');
        }
        Storage::disk('public')->assertExists($lama);

        $this->travel(2)->seconds();
        $simpan(UploadedFile::fake()->image('baru.png'));
        Storage::disk('public')->assertMissing($lama);
        $url = $user->refresh()->fotoUrl();

        $this->actingAs($this->user('OPERATOR ULT'))->get($url)->assertForbidden();
        $this->actingAs($admin = $this->user('SUPERADMIN'))->get($url)->assertOk();
        $this->get(route('users.show', $user->id))->assertOk()->assertSee($url);
        $this->assertTamuDitolak($url);

        $this->actingAs($admin)->delete(route('users.destroy', $user->id));
        $this->assertModelMissing($user);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_dokumen_faq_hanya_untuk_role_dengan_hak_akses_faq(): void
    {
        $this->actingAs($this->user('SUPERADMIN'))->post(route('faq.store'), ['pertanyaan' => 'A', 'file' => UploadedFile::fake()->image('a.png')])->assertSessionHasNoErrors();
        $faq = Faq::firstOrFail();

        $this->get($faq->fileUrl())->assertOk()->assertHeader('Content-Type', 'image/png');
        $operator = $this->user('OPERATOR KEGIATAN');
        $this->actingAs($operator)->get($faq->fileUrl())->assertOk();
        $operator->roles->permissions()->detach(Permissions::where('group_name', 'manage-faq')->value('id'));
        $this->actingAs($operator->fresh())->get($faq->fileUrl())->assertForbidden();
        $this->assertTamuDitolak($faq->fileUrl());
    }

    public function test_cap_stempel_tersimpan_dan_tercetak_di_tanda_terima(): void
    {
        // Folder public sementara agar test tidak menyentuh public/images yang asli
        $publik = sys_get_temp_dir().'/ult-publik-'.uniqid();
        File::copyDirectory(public_path('images/default'), "$publik/images/default");
        foreach (File::glob(public_path('*')) as $aset) {
            if (basename($aset) !== 'images') {
                symlink($aset, "$publik/".basename($aset));
            }
        }
        $this->app->usePublicPath($publik);
        $this->beforeApplicationDestroyed(function () use ($publik) {
            // Lepas symlink dulu agar isi public yang asli tidak ikut terhapus
            array_map('unlink', array_filter(File::glob("$publik/*"), 'is_link'));
            File::deleteDirectory($publik);
        });

        $this->actingAs($this->user('SUPERADMIN'));
        $id = Settings::value('settingsid');
        $unggah = fn () => $this->put(route('settings.update', $id), ['form_type' => 'tools', 'cap_stempel' => UploadedFile::fake()->image('cap.png', 20, 20)])->assertSessionHas('success');

        $this->assertNull(Settings::first()->capStempelDataUri());
        $unggah();
        $this->travel(2)->seconds();
        $unggah();
        $this->assertCount(1, File::files(public_path('images')));
        $this->assertFileExists(public_path('images/'.Settings::value('cap_stempel')));

        $uri = Settings::first()->capStempelDataUri();
        $this->assertStringStartsWith('data:image/png;base64,', $uri);
        $this->get(route('settings.index'))->assertOk()->assertSee($uri);

        $layanan = LayananULT::forceCreate(['userid' => auth()->id(), 'kategoritamuid' => KategoriTamu::value('id'), 'jenislayananid' => JenisLayanan::value('id'), 'tanggal' => now(), 'nama' => 'T', 'asal' => 'U', 'dokumen' => 'YA', 'status_penerimaan_berkas' => 'Sudah Diterima']);
        TandaTerima::create(['layananultid' => $layanan->id, 'nama_berkas' => 'x', 'jumlah_berkas' => 1, 'lampiran' => 'x', 'kelengkapan' => 'Lengkap']);

        // DomPDF menulis cache font ke storage/fonts yang dilacak git, jadi pakai folder sementara
        $sementara = sys_get_temp_dir().'/ult-'.uniqid();
        File::ensureDirectoryExists("$sementara/fonts");
        $this->app->useStoragePath($sementara);
        config(['dompdf.options.font_dir' => "$sementara/fonts", 'dompdf.options.font_cache' => "$sementara/fonts"]);
        $this->beforeApplicationDestroyed(fn () => File::deleteDirectory($sementara));

        foreach (['tanda-terima.download', 'layanan-ult.preview-tanda-terima'] as $route) {
            $cap = null;
            view()->composer('layanan-ult.tanda-terima', function ($view) use (&$cap) {
                $cap = $view->getData()['stempelImage'];
            });
            $this->get(route($route, $layanan->id))->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertSame($uri, $cap);
        }
    }
}
