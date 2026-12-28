<?php

namespace Tests\Feature;

use App\Models\FileDokumentasiRapat;
use App\Models\FileRapat;
use App\Models\JenisLayanan;
use App\Models\KategoriTamu;
use App\Models\LayananULT;
use App\Models\NotulensiRapat;
use App\Models\PenerimaanBerkasNonULT;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardDanBerkasNotulensiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function user(string $role): User
    {
        return User::create([
            'name' => $role,
            'username' => str()->random(8),
            'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', $role)->value('id'),
        ]);
    }

    private function userNotulensi(): User
    {
        $user = $this->user('KABAG');
        $id = Permissions::where('group_name', 'manage-notulensi-rapat')->value('id');
        $user->roles->permissions()->syncWithoutDetaching([$id]);
        PermissionAccess::updateOrCreate(['roleid' => $user->roleid, 'permissionsid' => $id], ['can_show' => true, 'can_create' => true, 'can_update' => true, 'can_delete' => true]);

        return $user->fresh();
    }

    public function test_grafik_menghitung_data_semua_petugas(): void
    {
        [$a, $b] = [$this->user('OPERATOR ULT'), $this->user('OPERATOR ULT')];
        foreach ([$a, $b, $b] as $user) {
            LayananULT::forceCreate(['userid' => $user->id, 'kategoritamuid' => KategoriTamu::value('id'), 'jenislayananid' => JenisLayanan::value('id'), 'tanggal' => now(), 'nama' => 'T', 'asal' => 'U', 'dokumen' => 'TIDAK']);
        }

        foreach ([$a, $b, $this->user('KABAG')] as $user) {
            $data = $this->actingAs($user)->get(route('dashboard.index'))->assertOk()->viewData('dataPerBulan');
            $this->assertCount(12, $data);
            $this->assertSame(3, $data[now()->month - 1]);
        }
    }

    public function test_grafik_berkas_non_ult_sama_dengan_daftarnya(): void
    {
        [$a, $b] = [$this->user('OPERATOR PERSURATAN NON ULT'), $this->user('OPERATOR PERSURATAN NON ULT')];
        foreach ([$a, $b, $b] as $user) {
            PenerimaanBerkasNonULT::forceCreate(['userid' => $user->id, 'nama_pengirim' => 'A', 'tanggal_surat_masuk' => now(), 'status_penerimaan_berkas' => 'Sudah Diterima', 'tanda_tangan' => '']);
        }

        foreach ([[$a, 1], [$b, 2], [$this->user('KABAG'), 3]] as [$user, $jumlah]) {
            $this->app->forgetInstance('datatables.request');
            $this->actingAs($user);
            $this->assertSame($jumlah, array_sum($this->get(route('dashboard.index'))->viewData('penerimaanBerkasNonULT')));
            $this->getJson(route('penerimaan-berkas-non-ult.getData').'?draw=1&start=0&length=10')->assertJsonPath('recordsTotal', $jumlah);
        }
    }

    public function test_berkas_notulensi_hanya_untuk_yang_berhak(): void
    {
        $pemilik = $this->userNotulensi();
        $nama = "rapat');alert(1);('.pdf";
        $this->actingAs($pemilik)->post(route('notulensi-rapat.store'), [
            'nama_rapat' => 'R', 'tanggal_rapat' => '2026-01-01', 'nama_pemimpin_rapat' => 'A', 'peserta_rapat' => 'B',
            'file_rapat_list' => [UploadedFile::fake()->createWithContent($nama, '%PDF-1.4 isi rapat')],
            'file_dokumentasi_list' => [UploadedFile::fake()->image('foto.png')],
        ])->assertSessionHasNoErrors();

        // Ekstensi palsu bisa terbuka sebagai halaman HTML, jadi ditolak
        $this->post(route('notulensi-rapat.store'), ['file_rapat_list' => [UploadedFile::fake()->createWithContent('x.html', '%PDF-1.4 x')]])
            ->assertSessionHasErrors('file_rapat_list.0');

        $notulensi = NotulensiRapat::firstOrFail();
        [$rapat, $foto] = [FileRapat::firstOrFail(), FileDokumentasiRapat::firstOrFail()];
        $this->assertSame(18, (int) $rapat->ukuran_file);
        Storage::disk('public')->assertExists([$rapat->path(), $foto->path()]);

        $urls = [route('notulensi-rapat.fileRapat', $rapat->id), route('notulensi-rapat.fileDokumentasi', $foto->id)];
        foreach ($urls as $url) {
            $response = $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
            $this->get($url, ['Range' => 'bytes=0-9'])->assertStatus(206);
        }
        $this->get(route('notulensi-rapat.show', $notulensi->id))->assertOk()->assertSee($urls[0])->assertSee($urls[1])
            ->assertDontSee('/storage/file_', false)->assertDontSee('&#039;);alert(1);(&#039;.pdf&#039;)', false);
        $this->get(route('notulensi-rapat.edit', $notulensi->id))->assertOk()->assertSee($urls[0])->assertSee($urls[1]);

        // Petugas lain, role tanpa akses, dan tamu
        foreach ([$this->user('KABAG'), $this->user('OPERATOR ULT')] as $lain) {
            $this->actingAs($lain);
            foreach ($urls as $url) {
                $this->get($url)->assertForbidden();
            }
        }
        auth()->logout();
        $this->get($urls[0])->assertRedirect(route('login'));

        $this->actingAs($pemilik)->delete(route('notulensi-rapat.deleteFileRapat', $rapat->id))->assertOk();
        Storage::disk('public')->assertMissing($rapat->path());
        $this->delete(route('notulensi-rapat.destroy', $notulensi->id));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
