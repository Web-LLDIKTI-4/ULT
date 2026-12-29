<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\LayananULT;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DashboardDummySeeder;
use Database\Seeders\FaqAccessSeeder;
use Database\Seeders\HapusDashboardDummySeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TampilanDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** Menu => judul tampilannya di dashboard */
    private const JUDUL = [
        'manage-ult' => 'Data Layanan Tamu',
        'manage-pengaduan' => 'Total Status Layanan Informasi',
        'manage-rekapitulasi-audiensi' => 'Data Rekapitulasi Audiensi',
        'manage-buku-register-pelayanan-informasi-publik' => 'Data Buku Register Pelayanan Informasi Publik',
        'manage-penerimaan-berkas-ult' => 'Data Penerimaan Berkas ULT',
        'manage-penerimaan-berkas-non-ult' => 'Data Penerimaan Berkas NON ULT',
        'manage-jadwal-kegiatan' => 'Data Jadwal Kegiatan LLDIKTI',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->actingAs(User::where('roleid', User::ROLE_SUPERADMIN)->firstOrFail());
    }

    private function idMenu(string $menu): int
    {
        return Permissions::where('group_name', $menu)->value('id');
    }

    /** Buat role lewat form dengan daftar menu => grafiknya ditampilkan atau tidak */
    private function buatRole(array $menu): User
    {
        $ids = collect($menu)->mapWithKeys(fn ($tampil, $nama) => [$this->idMenu($nama) => ['can_show' => 1] + ($tampil ? ['can_view_dashboard' => 1] : [])]);
        $this->post(route('roles.store'), ['jenis_role' => 'UJI', 'permissions' => $ids->keys()->all(), 'permission_accesses' => $ids->all()])->assertSessionHas('success');

        return User::create([
            'name' => 'Uji', 'username' => 'uji', 'email' => 'uji@example.test', 'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', 'UJI')->value('id'),
        ]);
    }

    public function test_setiap_menu_dengan_grafik_punya_judul_yang_diuji(): void
    {
        $this->assertSame(Permissions::DASHBOARD, array_keys(self::JUDUL));
        $this->assertSame(count(self::JUDUL), Permissions::whereIn('group_name', Permissions::DASHBOARD)->count());
    }

    public function test_grafik_mengikuti_pilihan_per_role(): void
    {
        // Selang-seling: tampil, sembunyi, tampil, ...
        $pilihan = collect(array_keys(self::JUDUL))->mapWithKeys(fn ($menu, $i) => [$menu => $i % 2 === 0]);
        $user = $this->buatRole($pilihan->all());

        $response = $this->actingAs($user)->get(route('dashboard.index'))->assertOk();
        foreach ($pilihan as $menu => $tampil) {
            $tampil ? $response->assertSee(self::JUDUL[$menu]) : $response->assertDontSee(self::JUDUL[$menu]);
        }

        // Data yang disembunyikan juga tidak dihitung
        $response->assertViewHas('dataPerBulan')->assertViewMissing('pengaduan_bulanan');
    }

    public function test_grafik_bisa_disembunyikan_dan_menunya_tetap_bisa_dibuka(): void
    {
        $user = $this->buatRole(['manage-ult' => true]);
        $id = $this->idMenu('manage-ult');

        $this->put(route('roles.update', $user->roleid), ['jenis_role' => 'UJI', 'permissions' => [$id], 'permission_accesses' => [$id => ['can_show' => 1]]])->assertSessionHas('success');
        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertOk()->assertDontSee('Data Layanan Tamu');
        $this->get(route('ult.index'))->assertOk();
    }

    public function test_checkbox_hanya_untuk_menu_yang_punya_grafik(): void
    {
        foreach ([route('roles.create'), route('roles.edit', User::ROLE_SUPERADMIN)] as $url) {
            $html = $this->get($url)->assertOk()->assertSee('Tampilan Dashboard')->getContent();
            $this->assertSame(count(Permissions::DASHBOARD), substr_count($html, '][can_view_dashboard]'));
        }
        $this->get(route('roles.show', User::ROLE_SUPERADMIN))->assertOk()->assertSee('Tampilan Dashboard');

        // Dipaksa lewat request untuk menu tanpa grafik: diabaikan
        $this->buatRole(['manage-panduan' => true]);
        $this->assertFalse(PermissionAccess::where('permissionsid', $this->idMenu('manage-panduan'))->latest('id')->first()->can_view_dashboard);
    }

    public function test_tombol_faq_otomatis_mengikuti_hak_akses(): void
    {
        $faq = Faq::create(['pertanyaan' => 'A', 'nama_file' => 'a.png', 'path_file' => UploadedFile::fake()->image('a.png')->store('faq', 'local')]);
        $superadmin = auth()->user();
        $user = $this->buatRole(['manage-ult' => false]);

        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertOk()->assertDontSee('faqTopbar')->assertDontSee('modalDetailFaq');
        $this->get(route('dashboard.faq'))->assertForbidden();
        $this->get($faq->fileUrl())->assertForbidden();

        // Cukup memilih hak aksesnya, tanpa centang apa pun
        $this->actingAs($superadmin)->put(route('roles.update', $user->roleid), [
            'jenis_role' => 'UJI', 'permissions' => [$this->idMenu('manage-faq')],
        ])->assertSessionHas('success');

        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertOk()->assertSee('faqTopbar');
        $this->get(route('dashboard.faq'))->assertOk()->assertDontSee('Tambah FAQ');
        $this->get($faq->fileUrl())->assertOk();
        $this->get(route('faq.create'))->assertForbidden();
        $this->delete(route('faq.destroy', $faq))->assertForbidden();
    }

    public function test_seeder_faq_memberi_semua_role_akses_baca_tanpa_mengubah_yang_sudah_ada(): void
    {
        $id = $this->idMenu('manage-faq');
        $user = $this->buatRole(['manage-ult' => false]);
        $superadmin = PermissionAccess::where('roleid', User::ROLE_SUPERADMIN)->where('permissionsid', $id)->first();
        $lain = PermissionAccess::where('permissionsid', '!=', $id)->orderBy('id')->get()->toArray();

        $this->seed(FaqAccessSeeder::class);
        $this->seed(FaqAccessSeeder::class);

        $this->assertSame(0, Role::whereDoesntHave('permissions', fn ($q) => $q->where('group_name', 'manage-faq'))->count());
        $this->assertSame(Role::count(), PermissionAccess::where('permissionsid', $id)->count());
        $this->assertSame(1, PermissionAccess::where('permissionsid', $id)->where(fn ($q) => $q->where('can_create', true)->orWhere('can_update', true)->orWhere('can_delete', true))->count(), 'Hanya Superadmin yang mengelola');
        $this->assertSame($superadmin->toArray(), $superadmin->fresh()->toArray());
        $this->assertSame($lain, PermissionAccess::where('permissionsid', '!=', $id)->orderBy('id')->get()->toArray());

        $this->actingAs($user->fresh())->get(route('dashboard.index'))->assertSee('faqTopbar');
        $this->get(route('faq.create'))->assertForbidden();
    }

    public function test_seeder_role_tidak_menimpa_pilihan_admin(): void
    {
        $hak = PermissionAccess::where('roleid', User::ROLE_SUPERADMIN)->where('permissionsid', $this->idMenu('manage-ult'));
        $this->assertTrue($hak->first()->can_view_dashboard);

        $hak->first()->update(['can_view_dashboard' => false]);
        $this->seed(RoleSeeder::class);
        $this->assertFalse($hak->first()->can_view_dashboard);
    }

    public function test_migration_mempertahankan_grafik_role_lama(): void
    {
        $sebelum = PermissionAccess::where('can_view_dashboard', true)->orderBy('id')->pluck('id')->all();
        $this->assertNotEmpty($sebelum);
        PermissionAccess::query()->update(['can_view_dashboard' => false]);

        // Isi ulang saja, tanpa mengubah struktur tabel di tengah transaksi test
        \Illuminate\Support\Facades\Schema::shouldReceive('table')->once();
        (require database_path('migrations/2026_12_28_100006_add_can_view_dashboard_to_permission_accesses_table.php'))->up();

        $this->assertSame($sebelum, PermissionAccess::where('can_view_dashboard', true)->orderBy('id')->pluck('id')->all());
    }

    public function test_seeder_dummy_mengisi_semua_grafik_dan_bisa_dihapus_tanpa_menyentuh_data_asli(): void
    {
        $asli = LayananULT::forceCreate(['userid' => auth()->id(), 'kategoritamuid' => DB::table('kategori_tamu')->value('id'), 'jenislayananid' => DB::table('jenis_layanan')->value('id'), 'tanggal' => now(), 'nama' => 'Data Asli', 'asal' => 'U', 'dokumen' => 'TIDAK']);

        $this->seed(DashboardDummySeeder::class);
        $jumlah = LayananULT::count();
        $this->seed(DashboardDummySeeder::class);
        $this->assertSame($jumlah, LayananULT::count(), 'Aman dijalankan ulang');

        $response = $this->get(route('dashboard.index'))->assertOk();
        foreach (['dataPerBulan', 'pengaduan_bulanan', 'rekapAudiensi', 'bukuRegister', 'penerimaanBerkasULT', 'penerimaanBerkasNonULT', 'jadwalKegiatan'] as $grafik) {
            $this->assertCount(12, array_filter($response->viewData($grafik)), "$grafik terisi setiap bulan");
        }
        foreach (['klasifikasi_layanan_ult', 'timkerja_chart', 'klasifikasi_layanan_pengaduan'] as $grafik) {
            $this->assertNotEmpty($response->viewData($grafik), $grafik);
        }
        foreach (['status_tindaklanjut_data', 'status_tindaklanjut_chart', 'statusPermohonanBukuRegister', 'topKategoriInformasi', 'jadwalKegiatanPj'] as $grafik) {
            $this->assertGreaterThan(0, array_sum($response->viewData($grafik)['values']), $grafik);
        }

        $this->seed(HapusDashboardDummySeeder::class);
        $this->assertSame([$asli->id], LayananULT::pluck('id')->all());
        foreach (['pengaduan', 'rekapitulasi_audiensi', 'buku_register_pelayanan_informasi_publik', 'penerimaan_berkas_non_ult', 'jadwal_kegiatan', 'tanda_terima', 'layanan_ult_tim_kerja', 'pengaduan_tim_kerja'] as $tabel) {
            $this->assertSame(0, DB::table($tabel)->count(), $tabel);
        }
    }

    public function test_seeder_dummy_ditolak_di_production(): void
    {
        $this->app['env'] = 'production';
        (new DashboardDummySeeder)->run();
        $this->assertSame(0, LayananULT::count());
    }
}
