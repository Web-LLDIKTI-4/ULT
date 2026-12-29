<?php

namespace Tests\Feature;

use App\Models\Panduan;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarDanPanduanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** Pengguna dengan role yang hanya punya satu hak akses */
    private function userDengan(?string $permission, array $hak = ['can_show' => true]): User
    {
        $role = Role::create(['jenis_role' => 'UJI '.str()->random(8)]);
        if ($permission) {
            $id = Permissions::where('group_name', $permission)->value('id') ?? $this->fail("Hak akses $permission tidak ada");
            $role->permissions()->attach($id);
            PermissionAccess::create(['roleid' => $role->id, 'permissionsid' => $id] + $hak + ['can_show' => false, 'can_create' => false, 'can_update' => false, 'can_delete' => false]);
        }

        return User::create([
            'name' => 'Uji', 'username' => str()->random(8), 'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => (string) random_int(1000000000, 9999999999), 'roleid' => $role->id,
        ]);
    }

    /** @return array<string, array<int, string>> judul menu utama => judul submenu */
    private function sidebar(string $html): array
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
        $xpath = new \DOMXPath($dom);
        $hasil = [];
        foreach ($xpath->query('//ul[@class="nav nav-primary"]/li') as $li) {
            $judul = trim($xpath->query('./a//p | ./h4', $li)->item(0)->textContent);
            $hasil[$judul] = array_map(fn ($p) => trim($p->textContent), iterator_to_array($xpath->query('.//ul//p', $li)));
        }

        return $hasil;
    }

    private function urut(array $judul): array
    {
        natcasesort($judul);

        return array_values($judul);
    }

    /** Menu yang tampil harus bisa dibuka beserta semua datatable-nya */
    public function test_setiap_menu_dan_datatable_cukup_dengan_hak_akses_menunya(): void
    {
        $dicek = 0;
        foreach (config('sidebar-menu') as $menu) {
            if (! isset($menu['route'], $menu['permission']) || isset($menu['roles'])) {
                continue;
            }
            $this->app->forgetInstance('datatables.request');
            $this->actingAs($this->userDengan($menu['permission']));
            $html = $this->get(route($menu['route']))->assertOk()->getContent();
            $sidebar = $this->sidebar($html);
            $this->assertContains($menu['title'], [...array_keys($sidebar), ...array_merge(...array_values($sidebar))], "Menu {$menu['title']} tidak tampil");

            preg_match_all('/ajax: \{\s*url: ("[^"]+")/', $html, $cocok);
            foreach ($cocok[1] as $url) {
                $url = json_decode($url);
                $this->assertSame(200, $this->getJson($url.'?draw=1&start=0&length=10')->status(), "{$menu['title']}: $url");
                $dicek++;
            }
        }
        $this->assertGreaterThan(25, $dicek);
    }

    public function test_menu_dengan_syarat_role_tidak_tampil_untuk_role_lain(): void
    {
        $menu = $this->sidebar($this->actingAs($this->userDengan('view-permissions'))->get(route('dashboard.index'))->assertOk()->getContent());
        $this->assertSame(['Dashboard'], array_keys($menu));
    }

    public function test_log_aktivitas_hanya_menampilkan_submenu_yang_diizinkan(): void
    {
        foreach (['manage-log-pengguna' => 'Aktivitas Pengguna', 'manage-history-hapus-layanan' => 'History Hapus Layanan'] as $permission => $judul) {
            $menu = $this->sidebar($this->actingAs($this->userDengan($permission))->get(route('dashboard.index'))->assertOk()->getContent());
            $this->assertSame(['Dashboard' => [], 'Log Aktivitas' => [$judul]], $menu);
            $this->get(route('log-aktivitas-layanan.index'))->assertForbidden();
        }
    }

    public function test_sidebar_urut_nama_dan_lengkap(): void
    {
        $superadmin = User::where('roleid', User::ROLE_SUPERADMIN)->firstOrFail();
        $superadmin->roles->permissions()->sync(Permissions::pluck('id'));
        $menu = $this->sidebar($this->actingAs($superadmin->fresh())->get(route('dashboard.index'))->assertOk()->getContent());

        $utama = array_keys($menu);
        $this->assertSame('Dashboard', array_shift($utama));
        $this->assertSame($this->urut($utama), $utama);
        foreach ($menu as $sub) {
            $this->assertSame($this->urut($sub), $sub);
        }

        // Tidak ada menu yang hilang atau pindah bagian
        $harapan = [];
        foreach (config('sidebar-menu') as $item) {
            if (isset($item['section']) || $item['type'] === 'nosection') {
                $harapan[$induk = $item['section'] ?? $item['title']] = [];
            } else {
                $harapan[$induk][] = $item['title'];
            }
        }
        $this->assertEqualsCanonicalizing(array_keys($harapan), array_keys($menu));
        foreach ($harapan as $induk => $sub) {
            $this->assertEqualsCanonicalizing($sub, $menu[$induk], $induk);
        }
    }

    public function test_panduan_mengikuti_hak_akses(): void
    {
        $panduan = Panduan::create(['judul' => 'Cara', 'deskripsi' => 'x']);
        $daftar = route('panduan.getData').'?draw=1&start=0&length=10';

        // Tanpa hak akses: menu tidak tampil, URL langsung ditolak
        $this->actingAs($this->userDengan(null));
        $this->assertArrayNotHasKey('Panduan', $this->sidebar($this->get(route('dashboard.index'))->assertOk()->getContent()));
        foreach ([route('panduan.index'), route('panduan.show', $panduan->id), route('panduan.file', $panduan->id), $daftar, route('panduan.export')] as $url) {
            $this->get($url)->assertForbidden();
        }

        // Hak lihat saja
        $this->actingAs($this->userDengan('manage-panduan'));
        $this->assertArrayHasKey('Panduan', $this->sidebar($this->get(route('panduan.index'))->assertOk()->assertDontSee('Tambah Data')->getContent()));
        $aksi = $this->getJson($daftar)->assertOk()->assertJsonPath('recordsTotal', 1)->json('data.0.action');
        $this->assertStringContainsString('/show', $aksi);
        $this->assertStringNotContainsString('/edit', $aksi);
        $this->assertStringNotContainsString('showDeleteModal', $aksi);
        $this->get(route('panduan.show', $panduan->id))->assertOk();
        $this->get(route('panduan.create'))->assertForbidden();
        $this->post(route('panduan.store'), ['judul' => 'B', 'deskripsi' => 'B'])->assertForbidden();
        $this->put(route('panduan.update', $panduan->id), ['judul' => 'B', 'deskripsi' => 'B'])->assertForbidden();
        $this->delete(route('panduan.destroy', $panduan->id))->assertForbidden();
        $this->post(route('panduan.import'))->assertForbidden();

        // Hak penuh untuk role selain Superadmin
        $this->app->forgetInstance('datatables.request');
        $this->actingAs($this->userDengan('manage-panduan', ['can_show' => true, 'can_create' => true, 'can_update' => true, 'can_delete' => true]));
        $this->get(route('panduan.index'))->assertOk()->assertSee('Tambah Data');
        $this->assertStringContainsString('/edit', $this->getJson($daftar)->assertOk()->json('data.0.action'));
        $this->put(route('panduan.update', $panduan->id), ['judul' => 'Baru', 'deskripsi' => 'x'])->assertSessionHasNoErrors();
        $this->assertSame('Baru', $panduan->fresh()->judul);
        $this->delete(route('panduan.destroy', $panduan->id))->assertSessionHas('success');
        $this->assertModelMissing($panduan);
    }
}
