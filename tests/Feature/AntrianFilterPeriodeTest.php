<?php

namespace Tests\Feature;

use App\Models\Permissions;
use App\Models\PermissionAccess;
use App\Models\Queue;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AntrianFilterPeriodeTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-05-20 10:00:00');

        foreach ([
            'ULT001' => '2026-05-20 08:00:00', // hari ini
            'ULT002' => '2026-05-01 08:00:00', // bulan ini
            'ULT003' => '2026-01-10 08:00:00', // tahun ini
            'ULT004' => '2025-05-31 23:59:59', // tahun lalu, bulan sama
            'ULT005' => '2024-12-31 23:59:59',
        ] as $number => $waktu) {
            Queue::forceCreate(['number' => $number, 'status' => 'finished', 'created_at' => $waktu, 'updated_at' => $waktu]);
        }

        $role = Role::create(['jenis_role' => 'UJI ANTRIAN']);
        $id = Permissions::where('group_name', 'manage-antrian')->value('id');
        $role->permissions()->attach($id);
        PermissionAccess::create(['roleid' => $role->id, 'permissionsid' => $id, 'can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false]);
        $this->actingAs(User::create([
            'name' => 'Uji', 'username' => 'ujiantrian', 'email' => 'uji@example.test',
            'password' => 'password', 'phone' => '081234567890', 'roleid' => $role->id,
        ]));
    }

    public static function periode(): array
    {
        return [
            'default hari ini' => [[], ['ULT001']],
            'hari ini mengabaikan bulan' => [['filter_col_bulan' => 1], ['ULT001']],
            'ALL' => [['filter_col_periode' => 'ALL'], ['ULT001', 'ULT002', 'ULT003', 'ULT004', 'ULT005']],
            'ALL + bulan' => [['filter_col_periode' => 'ALL', 'filter_col_bulan' => 5], ['ULT001', 'ULT002', 'ULT004']],
            'per tahun' => [['filter_col_periode' => 2026], ['ULT001', 'ULT002', 'ULT003']],
            'per bulan' => [['filter_col_periode' => 2026, 'filter_col_bulan' => 5], ['ULT001', 'ULT002']],
            'tahun tanpa data' => [['filter_col_periode' => 2020], []],
            'bulan tidak valid diabaikan' => [['filter_col_periode' => 2026, 'filter_col_bulan' => 13], ['ULT001', 'ULT002', 'ULT003']],
            'periode tidak valid' => [['filter_col_periode' => "2026' OR 1=1"], ['ULT001']],
            'periode array' => [['filter_col_periode' => ['ALL'], 'filter_col_bulan' => [5]], ['ULT001']],
        ];
    }

    #[DataProvider('periode')]
    public function test_filter_periode(array $filter, array $harapan): void
    {
        $response = $this->getJson(route('antrian.getData', $filter + ['draw' => 1, 'start' => 0, 'length' => 50]))->assertOk();

        $this->assertEqualsCanonicalizing($harapan, array_column($response->json('data'), 'number'));
        $this->assertSame(count($harapan), $response->json('recordsTotal'));
    }

    public static function urutan(): array
    {
        return [
            'default terbaru' => [0, 'asc', ['ULT001', 'ULT002', 'ULT003', 'ULT004', 'ULT005']],
            'nomor turun' => [1, 'desc', ['ULT005', 'ULT004', 'ULT003', 'ULT002', 'ULT001']],
            'waktu cetak naik' => [4, 'asc', ['ULT005', 'ULT004', 'ULT003', 'ULT002', 'ULT001']],
            'status sama, terbaru dulu' => [5, 'asc', ['ULT001', 'ULT002', 'ULT003', 'ULT004', 'ULT005']],
        ];
    }

    #[DataProvider('urutan')]
    public function test_urutan_kolom(int $kolom, string $arah, array $harapan): void
    {
        $columns = array_map(fn ($nama) => ['data' => $nama, 'name' => $nama, 'orderable' => 'true', 'searchable' => 'false'],
            ['DT_RowIndex', 'number', 'called_at', 'finished_at', 'created_at', 'status']);

        $response = $this->getJson(route('antrian.getData', [
            'draw' => 1, 'start' => 0, 'length' => 50, 'filter_col_periode' => 'ALL',
            'columns' => $columns, 'order' => [['column' => $kolom, 'dir' => $arah]],
        ]))->assertOk();

        $this->assertSame($harapan, array_column($response->json('data'), 'number'));
    }

    public function test_halaman_menampilkan_pilihan_periode_dan_bulan(): void
    {
        $response = $this->get(route('antrian.index'))->assertOk();

        $this->assertSame(['ALL', 2026, 2025, 2024], array_keys($response->viewData('periode_options')));
        $response->assertSeeInOrder(['Hari Ini', 'ALL', '2026', '2025', '2024', 'Januari', 'Desember']);
    }

    public function test_halaman_tetap_terbuka_tanpa_data(): void
    {
        Queue::query()->delete();

        $response = $this->get(route('antrian.index'))->assertOk();
        $this->assertSame(['ALL', 2026], array_keys($response->viewData('periode_options')));
    }
}
