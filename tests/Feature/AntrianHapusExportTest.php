<?php

namespace Tests\Feature;

use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Queue;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Export sesuai data yang tampil, dan hapus per baris dari kolom Aksi */
class AntrianHapusExportTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-05-20 10:00:00');

        foreach ([
            ['ULT001', '2026-05-20 08:00:00', 'waiting'],
            ['ULT002', '2026-05-01 08:00:00', 'served'],
            ['ULT003', '2026-01-10 08:00:00', 'finished'],
            ['ULT001', '2025-05-31 08:00:00', 'finished'],
        ] as [$number, $waktu, $status]) {
            Queue::forceCreate(['number' => $number, 'status' => $status, 'created_at' => $waktu, 'updated_at' => $waktu]);
        }
    }

    private function masuk(bool $bolehHapus = true): User
    {
        $role = Role::create(['jenis_role' => 'UJI ANTRIAN']);
        $id = Permissions::where('group_name', 'manage-antrian')->value('id');
        $role->permissions()->attach($id);
        PermissionAccess::create(['roleid' => $role->id, 'permissionsid' => $id, 'can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => $bolehHapus]);
        $user = User::create([
            'name' => 'Uji', 'username' => 'ujiantrian', 'email' => 'uji@example.test',
            'password' => 'password', 'phone' => '081234567890', 'roleid' => $role->id,
        ]);
        $this->actingAs($user);

        return $user;
    }

    /** @return array<int, int> id yang tampil di tabel */
    private function tampil(array $filter): array
    {
        $param = ['draw' => 1, 'start' => 0, 'length' => 50, 'search' => ['value' => $filter['query'] ?? '', 'regex' => 'false']] + $filter;

        return array_column($this->getJson(route('antrian.getData', $param))->assertOk()->json('data'), 'id');
    }

    public static function filter(): array
    {
        return [
            'hari ini' => [[], 1],
            'ALL' => [['filter_col_periode' => 'ALL'], 4],
            'tahun' => [['filter_col_periode' => '2026'], 3],
            'tahun + bulan' => [['filter_col_periode' => '2026', 'filter_col_bulan' => '5'], 2],
            'ALL + bulan' => [['filter_col_periode' => 'ALL', 'filter_col_bulan' => '5'], 3],
            'pencarian' => [['filter_col_periode' => 'ALL', 'query' => 'ULT001'], 2],
            'periode tidak valid' => [['filter_col_periode' => 'x'], 1],
        ];
    }

    #[DataProvider('filter')]
    public function test_export_sama_dengan_yang_tampil(array $filter, int $jumlah): void
    {
        $user = $this->masuk();
        $tampil = $this->tampil($filter);
        $this->assertCount($jumlah, $tampil);

        $response = $this->get(route('antrian.export', $filter))->assertOk();
        $sheet = IOFactory::load($response->getFile()->getPathname())->getActiveSheet()->toArray();
        $this->assertSame(['No', 'Nomor Antrian', 'Waktu Dipanggil', 'Waktu Selesai', 'Waktu Cetak Antrian', 'Status'], $sheet[0]);
        $harapan = Queue::whereIn('id', $tampil)->latest()->get()->map(fn ($q) => [$q->number, $q->created_at->format('d-m-Y H:i'), Queue::STATUS[$q->status]])->all();
        $this->assertSame($harapan, array_map(fn ($b) => [$b[1], $b[4], $b[5]], array_slice($sheet, 1)));

        $this->assertDatabaseHas('log_pengguna', ['userid' => $user->id, 'aktivitas' => 'Berhasil Meng Export Data Antrian']);
    }

    public function test_hapus_satu_baris(): void
    {
        $user = $this->masuk();
        $antrian = Queue::where('number', 'ULT001')->oldest()->first(); // nomor yang sama ada di hari lain

        $baris = collect($this->getJson(route('antrian.getData', ['draw' => 1, 'start' => 0, 'length' => 50, 'filter_col_periode' => 'ALL']))->json('data'));
        $this->assertStringContainsString("showDeleteModal({$antrian->id})", $baris->firstWhere('id', $antrian->id)['action']);
        $this->get(route('antrian.index'))->assertOk()->assertSee('Aksi')->assertSee('id="modalHapusAntrian"', false);

        $this->deleteJson(route('antrian.destroy', $antrian->id))->assertOk()->assertJson(['message' => 'Antrian ULT001 berhasil dihapus.']);

        $this->assertModelMissing($antrian);
        $this->assertSame(3, Queue::count());
        $this->assertDatabaseHas('log_pengguna', ['userid' => $user->id, 'keterangan' => 'Berhasil menghapus antrian ULT001 tanggal 31-05-2025 08:00.']);

        $this->deleteJson(route('antrian.destroy', $antrian->id))->assertNotFound()->assertJsonStructure(['message']);
        $this->assertSame(3, Queue::count());
    }

    public function test_tanpa_hak_hapus_kolom_aksi_tidak_ada_dan_aksi_ditolak(): void
    {
        $this->masuk(bolehHapus: false);

        $this->get(route('antrian.index'))->assertOk()->assertDontSee('id="modalHapusAntrian"', false)->assertDontSee('Aksi')->assertSee('Export');
        $this->assertStringNotContainsString('showDeleteModal', $this->getJson(route('antrian.getData', ['draw' => 1, 'start' => 0, 'length' => 50]))->getContent());
        $this->deleteJson(route('antrian.destroy', Queue::value('id')))->assertForbidden();
        $this->assertSame(4, Queue::count());
    }
}
