<?php

namespace Tests\Feature;

use App\Exports\BukuRegisterExport;
use App\Exports\JadwalKegiatanPimpinanExport;
use App\Exports\layananULTExport;
use App\Exports\PengaduanExport;
use App\Exports\RekapitulasiAudiensiExport;
use App\Http\Middleware\PermissionsMiddleware;
use App\Models\BukuRegisterPelayananInformasiPublik;
use App\Models\FileRapat;
use App\Models\JadwalKegiatanPimpinan;
use App\Models\JenisLayanan;
use App\Models\KategoriInformasi;
use App\Models\KategoriTamu;
use App\Models\LayananULT;
use App\Models\NotulensiRapat;
use App\Models\Pengaduan;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\PlatformPengaduan;
use App\Models\RekapitulasiAudiensi;
use App\Models\Role;
use App\Models\StatusPengaduan;
use App\Models\StatusTindakLanjut;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class HakAksesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** Route yang cukup dengan akses menu, atau hak aksinya dicek Policy di controller */
    private const TANPA_HAK_AKSI = [
        'index', 'getData', 'data', 'export', 'users.pengusul',
        'antrian.loket.called', 'antrian.loket.served', 'antrian.loket.finished',
        'standar-pelayanan.lihat', 'standar-pelayanan.unduh',
        'users.transfer', 'users.transferSummary',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** @return array<int, array{RoutingRoute, string}> route beserta permission-nya */
    private function routeBerizin(): array
    {
        $hasil = [];
        foreach (Route::getRoutes() as $route) {
            foreach ($route->gatherMiddleware() as $middleware) {
                if (is_string($middleware) && str_starts_with($middleware, 'permissions:')) {
                    $hasil[] = [$route, Str::after($middleware, 'permissions:')];
                }
            }
        }

        return $hasil;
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

    private function lolosMiddleware(RoutingRoute $route, string $permission): bool
    {
        $request = Request::create('/');
        $request->setRouteResolver(fn () => $route);

        try {
            return (new PermissionsMiddleware)->handle($request, fn () => response('ok'), $permission)->getContent() === 'ok';
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());

            return false;
        }
    }

    /** Gagal jika ada route baru yang hak aksinya belum ditentukan */
    public function test_semua_route_berizin_sudah_dipetakan(): void
    {
        $belum = [];
        foreach ($this->routeBerizin() as [$route, $permission]) {
            $nama = (string) $route->getName();
            $aksi = Str::afterLast($nama, '.');
            if (! isset(PermissionsMiddleware::ABILITIES[$aksi])
                && ! in_array($permission, PermissionsMiddleware::WITHOUT_ABILITIES, true)
                && ! array_intersect([$nama, $aksi], self::TANPA_HAK_AKSI)) {
                $belum[] = $nama ?: $route->uri();
            }
        }

        $this->assertSame([], $belum);
    }

    public function test_setiap_aksi_butuh_hak_yang_tepat(): void
    {
        $user = $this->user('KABAG');
        $user->roles->permissions()->sync(Permissions::pluck('id'));
        $this->actingAs($user = $user->fresh());

        $semuaHak = array_values(array_unique(PermissionsMiddleware::ABILITIES));
        $atur = function (array $hak) use ($user) {
            foreach (Permissions::pluck('id') as $id) {
                PermissionAccess::updateOrCreate(['roleid' => $user->roleid, 'permissionsid' => $id], $hak);
            }
        };

        $dicek = 0;
        foreach ($semuaHak as $hak) {
            $routes = array_filter($this->routeBerizin(), fn ($r) => (PermissionsMiddleware::ABILITIES[Str::afterLast((string) $r[0]->getName(), '.')] ?? null) === $hak
                && ! in_array($r[1], PermissionsMiddleware::WITHOUT_ABILITIES, true));

            $atur([...array_fill_keys($semuaHak, true), $hak => false]);
            foreach ($routes as [$route, $permission]) {
                $this->assertFalse($this->lolosMiddleware($route, $permission), "{$route->getName()} lolos tanpa $hak");
            }

            $atur([...array_fill_keys($semuaHak, false), $hak => true]);
            foreach ($routes as [$route, $permission]) {
                $this->assertTrue($this->lolosMiddleware($route, $permission), "{$route->getName()} ditolak padahal punya $hak");
                $dicek++;
            }
        }

        $this->assertGreaterThan(150, $dicek);
    }

    public function test_role_baca_saja_ditolak_lewat_url_langsung(): void
    {
        $this->actingAs($this->user('KABAG'));

        $this->get(route('ult.index'))->assertOk();
        $this->get(route('ult.create'))->assertForbidden();
        $this->post(route('ult.store'))->assertForbidden();
        $this->put(route('ult.update', 1))->assertForbidden();
        $this->delete(route('ult.destroy', 1))->assertForbidden();
        $this->post(route('pengaduan.import'))->assertForbidden();
        $this->get(route('penerimaan-berkas-ult.updateStatus', 1))->assertForbidden();
        $this->put(route('penerimaan-berkas-ult.updateSignPegawai', 1))->assertForbidden();
    }

    public function test_role_dengan_hak_penuh_tetap_bisa_bekerja(): void
    {
        $this->actingAs($this->user('OPERATOR ULT'));
        $this->get(route('ult.create'))->assertOk();
        $this->post(route('ult.store'))->assertSessionHasErrors();

        $this->actingAs($this->user('SUPERADMIN'));
        $this->get(route('users.create'))->assertOk();
        $this->get(route('users.pengusul'))->assertOk()->assertSee(route('users.create'));
        $this->get(route('roles.edit', 5))->assertOk();
    }

    public function test_menu_pengguna_mengikuti_hak_role(): void
    {
        $kabag = $this->user('KABAG');
        $target = $this->user('OPERATOR KEGIATAN');
        $id = Permissions::where('group_name', 'manage-users')->value('id');
        $kabag->roles->permissions()->attach($id);
        PermissionAccess::create(['roleid' => $kabag->roleid, 'permissionsid' => $id, 'can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false]);
        $this->actingAs($kabag->fresh());

        $this->get(route('users.index'))->assertOk();
        $this->get(route('users.show', $target->id))->assertOk();
        $this->get(route('users.pengusul'))->assertOk()->assertDontSee(route('users.create'));
        $this->post(route('users.store'))->assertForbidden();
        $this->put(route('users.update', $target->id))->assertForbidden();
        $this->put(route('users.update_status', $target->id), ['status' => 'inactive'])->assertForbidden();
        $this->delete(route('users.destroy', $target->id))->assertForbidden();
        $this->assertModelExists($target);
    }

    /** Role diberi hak penuh untuk satu menu */
    private function beriHakPenuh(User $user, string $permission): User
    {
        $id = Permissions::where('group_name', $permission)->value('id');
        $user->roles->permissions()->syncWithoutDetaching([$id]);
        PermissionAccess::updateOrCreate(['roleid' => $user->roleid, 'permissionsid' => $id], ['can_show' => true, 'can_create' => true, 'can_update' => true, 'can_delete' => true]);

        return $user->fresh();
    }

    private function dataForm(User $user, int $role): array
    {
        return ['name' => 'Diubah', 'username' => $user->username, 'email' => $user->email, 'phone' => (string) random_int(1000000, 9999999), 'role' => $role];
    }

    public function test_role_dan_akun_superadmin_hanya_untuk_superadmin(): void
    {
        $kabag = $this->beriHakPenuh($this->user('KABAG'), 'manage-users');
        $kabag = $this->beriHakPenuh($kabag, 'manage-roles');
        $superadmin = $this->user('SUPERADMIN');
        $biasa = $this->user('OPERATOR KEGIATAN');
        $this->actingAs($kabag);

        // Tidak bisa menaikkan diri sendiri, orang lain, atau membuat Superadmin baru
        foreach ([$kabag, $biasa] as $user) {
            $this->put(route('users.update', $user->id), $this->dataForm($user, 1))->assertSessionHasErrors('role');
            $this->assertNotSame(1, $user->fresh()->roleid);
        }
        $this->post(route('users.store'), ['username' => 'barusekali', 'email' => 'baru@example.test', 'password' => 'Rahasia#123', 'password_confirmation' => 'Rahasia#123'] + $this->dataForm($biasa, 1))->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['username' => 'barusekali']);

        $this->put(route('users.update', $superadmin->id), $this->dataForm($superadmin, 5))->assertForbidden();
        $this->put(route('users.update_status', $superadmin->id), ['status' => 'inactive'])->assertForbidden();
        $this->assertSame(['SUPERADMIN', 1], [$superadmin->fresh()->name, $superadmin->fresh()->roleid]);
        $this->get(route('roles.edit', 1))->assertForbidden();
        $this->put(route('roles.update', 1), ['jenis_role' => 'X', 'permissions' => [1]])->assertForbidden();

        // Pekerjaan normal tetap jalan
        $this->put(route('users.update', $biasa->id), $this->dataForm($biasa, $biasa->roleid))->assertSessionHasNoErrors()->assertRedirect(route('users.index'));
        $this->assertSame('Diubah', $biasa->fresh()->name);
        $this->get(route('roles.edit', 5))->assertOk();

        $this->actingAs($superadmin);
        $this->put(route('users.update', $biasa->id), $this->dataForm($biasa, 1))->assertSessionHasNoErrors();
        $this->assertSame(1, $biasa->fresh()->roleid);
        $this->get(route('roles.edit', 1))->assertOk();
    }

    public function test_notulensi_hanya_untuk_pemilik_dan_superadmin(): void
    {
        Storage::fake('public');
        $pemilik = $this->beriHakPenuh($this->user('KABAG'), 'manage-notulensi-rapat');
        $lain = $this->user('KABAG');
        $notulensi = NotulensiRapat::create(['user_id' => $pemilik->id, 'nama_rapat' => 'Rahasia', 'tanggal_rapat' => '2026-01-01', 'nama_pemimpin_rapat' => 'A', 'peserta_rapat' => 'B', 'deskripsi' => 'C']);
        $file = FileRapat::create(['notulensi_rapat_id' => $notulensi->id, 'nama_file' => 'a.pdf', 'ukuran_file' => 1]);
        $data = ['nama_rapat' => 'Baru', 'tanggal_rapat' => '2026-01-02', 'nama_pemimpin_rapat' => 'A', 'peserta_rapat' => 'B'];

        $this->actingAs($lain);
        $this->get(route('notulensi-rapat.show', $notulensi->id))->assertForbidden();
        $this->get(route('notulensi-rapat.edit', $notulensi->id))->assertForbidden();
        $this->put(route('notulensi-rapat.update', $notulensi->id), $data)->assertForbidden();
        $this->delete(route('notulensi-rapat.deleteFileRapat', $file->id))->assertForbidden();
        $this->delete(route('notulensi-rapat.destroy', $notulensi->id))->assertForbidden();
        $this->assertSame('Rahasia', $notulensi->fresh()->nama_rapat);
        $this->assertModelExists($file);

        $this->actingAs($this->beriHakPenuh($this->user('SUPERADMIN'), 'manage-notulensi-rapat'));
        $this->get(route('notulensi-rapat.show', $notulensi->id))->assertOk();

        $this->actingAs($pemilik);
        $this->get(route('notulensi-rapat.show', $notulensi->id))->assertOk();
        $this->get(route('notulensi-rapat.edit', $notulensi->id))->assertOk();
        $this->put(route('notulensi-rapat.update', $notulensi->id), $data)->assertSessionHasNoErrors();
        $this->assertSame('Baru', $notulensi->fresh()->nama_rapat);
        $this->delete(route('notulensi-rapat.deleteFileRapat', $file->id))->assertOk();
        $this->delete(route('notulensi-rapat.destroy', $notulensi->id));
        $this->assertModelMissing($notulensi);
    }

    public function test_jadwal_pimpinan_mengikuti_hak_akses_role(): void
    {
        $sekretaris = $this->user('SEKRETARIS');
        $data = ['nama_kegiatan' => 'Rapat', 'tanggal_mulai_acara' => '2026-01-01 08:00', 'tempat_kegiatan' => 'Aula', 'keterangan' => ''];

        // Keterangan opsional saat tambah dan ubah
        $this->actingAs($sekretaris)->post(route('jadwal-kegiatan-pimpinan.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('jadwal-kegiatan-pimpinan.index'));
        $jadwal = JadwalKegiatanPimpinan::firstOrFail();
        $this->assertNull($jadwal->keterangan);

        // Kabag: melihat semua jadwal, tetapi tidak bisa mengubah
        $this->actingAs($this->user('KABAG'));
        $baris = $this->getJson(route('jadwal-kegiatan-pimpinan.getData').'?draw=1&start=0&length=10')->assertOk()->assertJsonPath('recordsTotal', 1)->json('data.0');
        $this->assertStringContainsString('/show', $baris['action']);
        $this->assertStringNotContainsString('/edit', $baris['action']);
        $this->get(route('jadwal-kegiatan-pimpinan.show', $jadwal->id))->assertOk()->assertSee('Rapat');
        $this->put(route('jadwal-kegiatan-pimpinan.update', $jadwal->id), $data)->assertForbidden();
        $this->delete(route('jadwal-kegiatan-pimpinan.destroy', $jadwal->id))->assertForbidden();
        $this->assertCount(1, (new JadwalKegiatanPimpinanExport(['ids' => (string) $jadwal->id]))->collection());

        // Tanpa akses menu
        $this->actingAs($this->user('OPERATOR KEGIATAN'))->get(route('jadwal-kegiatan-pimpinan.show', $jadwal->id))->assertForbidden();

        // Sekretaris lain dengan hak ubah bisa melanjutkan
        $this->actingAs($this->user('SEKRETARIS'))->put(route('jadwal-kegiatan-pimpinan.update', $jadwal->id), ['nama_kegiatan' => 'Baru'] + $data)->assertSessionHasNoErrors();
        $this->assertSame('Baru', $jadwal->fresh()->nama_kegiatan);
    }

    /** Data petugas lain boleh dibuka selama role-nya diberi hak lihat */
    public function test_buku_register_informasi_dan_ult_mengikuti_hak_akses_role(): void
    {
        $pemilik = $this->user('OPERATOR ULT');
        $ult = LayananULT::forceCreate(['userid' => $pemilik->id, 'kategoritamuid' => KategoriTamu::value('id'), 'jenislayananid' => JenisLayanan::value('id'), 'tanggal' => '2026-01-01 08:00:00', 'nama' => 'Tamu', 'asal' => 'Umum', 'dokumen' => 'TIDAK']);

        $this->actingAs($this->user('OPERATOR ULT'))->get(route('ult.show', $ult->id))->assertOk();
        $this->get(route('buku-register-pelayanan-informasi-publik.show', 1))->assertForbidden();
        $this->get(route('pengaduan.show', 1))->assertForbidden();

        $this->actingAs($this->user('OPERATOR KEGIATAN'))->get(route('ult.show', $ult->id))->assertForbidden();
    }

    /** Daftar, detail, dan export tidak lagi disaring berdasarkan pemilik atau ID role */
    public function test_role_baru_dengan_hak_lihat_melihat_semua_data(): void
    {
        $pemilik = $this->user('OPERATOR ULT')->id;
        $kategoriTamu = KategoriTamu::value('id');
        $hariIni = now()->toDateString();

        $data = [
            'ult' => ['manage-ult', new layananULTExport, LayananULT::forceCreate(['userid' => $pemilik, 'kategoritamuid' => $kategoriTamu, 'jenislayananid' => JenisLayanan::value('id'), 'tanggal' => $hariIni, 'nama' => 'Tamu', 'asal' => 'Umum', 'dokumen' => 'TIDAK'])],
            'pengaduan' => ['manage-pengaduan', new PengaduanExport, Pengaduan::forceCreate(['userid' => $pemilik, 'platformid' => PlatformPengaduan::value('id'), 'kategoritamuid' => $kategoriTamu, 'statuspengaduanid' => StatusPengaduan::value('id'), 'statustindaklanjutid' => StatusTindakLanjut::value('id'), 'tanggal_pengaduan' => $hariIni, 'identitas_pelapor' => 'Pelapor', 'nama_instansi' => 'Umum', 'deskripsi_pengaduan' => 'x'])],
            'buku-register-pelayanan-informasi-publik' => ['manage-buku-register-pelayanan-informasi-publik', new BukuRegisterExport, BukuRegisterPelayananInformasiPublik::forceCreate(['userid' => $pemilik, 'kategoriinformasiid' => KategoriInformasi::value('id'), 'nomor_register' => '1', 'nama_pemohon' => 'A', 'asal_pemohon' => 'B', 'kontak_pemohon' => 'C', 'informasi_yang_diminta' => 'D', 'tujuan_permintaan_informasi' => 'E', 'waktu_permintaan_informasi' => $hariIni, 'waktu_dan_tanggapan_permohonan' => $hariIni])],
            'rekapitulasi-audiensi' => ['manage-rekapitulasi-audiensi', new RekapitulasiAudiensiExport, RekapitulasiAudiensi::forceCreate(['userid' => $pemilik, 'nama_tamu' => 'A', 'asal_tamu' => 'B', 'kontak' => 'C', 'tanggal_audiensi' => $hariIni])],
        ];

        $role = Role::create(['jenis_role' => 'PENGAWAS']);
        $pengawas = $this->user('PENGAWAS');
        $luar = $this->user('OPERATOR KEGIATAN');

        foreach ($data as $prefix => [$permission, $export, $item]) {
            $id = Permissions::where('group_name', $permission)->value('id');
            $role->permissions()->attach($id);
            PermissionAccess::create(['roleid' => $role->id, 'permissionsid' => $id, 'can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false]);
            $daftar = route("$prefix.getData").'?draw=1&start=0&length=10';

            $this->app->forgetInstance('datatables.request');
            $this->actingAs($pengawas->fresh());
            $this->get(route("$prefix.index"))->assertOk();
            $this->getJson($daftar)->assertOk()->assertJsonPath('recordsTotal', 1);
            $this->get(route("$prefix.show", $item->id))->assertOk();
            $this->get(route("$prefix.edit", $item->id))->assertForbidden();
            $this->delete(route("$prefix.destroy", $item->id))->assertForbidden();
            $this->assertStringContainsString('attachment', (string) $this->get(route("$prefix.export"))->assertOk()->headers->get('content-disposition'), $prefix);
            $this->assertCount(1, $export->collection(), $prefix);

            $this->actingAs($luar);
            $this->getJson($daftar)->assertForbidden();
            $this->get(route("$prefix.export"))->assertForbidden();
        }
    }

    public function test_sekretaris_lain_bisa_melanjutkan_rekap_audiensi(): void
    {
        $rekap = RekapitulasiAudiensi::forceCreate(['userid' => $this->user('SEKRETARIS')->id, 'nama_tamu' => 'A', 'asal_tamu' => 'B', 'kontak' => 'C', 'tanggal_audiensi' => '2026-01-01']);

        $this->actingAs($this->user('SEKRETARIS'));
        $this->get(route('rekapitulasi-audiensi.edit', $rekap->id))->assertOk();
        $this->put(route('rekapitulasi-audiensi.update', $rekap->id), ['nama_tamu' => 'Baru', 'asal_tamu' => 'B', 'kontak' => 'C', 'tanggal_audiensi' => '2026-01-01'])->assertSessionHas('success');
        $this->assertSame('Baru', $rekap->fresh()->nama_tamu);
        $this->delete(route('rekapitulasi-audiensi.destroy', $rekap->id))->assertSessionHas('success');
        $this->assertModelMissing($rekap);
    }
}
