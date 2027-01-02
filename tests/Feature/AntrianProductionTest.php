<?php

namespace Tests\Feature;

use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Queue;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Sumber data halaman Data Antrian: production bila sync aktif, selain itu lokal */
class AntrianProductionTest extends TestCase
{
    use RefreshDatabase;

    private const ENV = ['SYNC_TO_PRODUCTION' => 'true', 'API_TOKEN' => 'token-uji', 'PRODUCTION_API_URL' => 'https://production.test/mysql-proxy.php'];

    protected bool $seed = true;

    private array $envAsli = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-05-20 10:00:00');
        Http::preventStrayRequests();

        foreach (array_keys(self::ENV) as $key) {
            $this->envAsli[$key] = [$_ENV[$key] ?? null, $_SERVER[$key] ?? null];
        }

        $this->isi('queues', ['LOKAL1' => '2026-05-20 08:00:00']);

        $role = Role::create(['jenis_role' => 'UJI ANTRIAN']);
        $id = Permissions::where('group_name', 'manage-antrian')->value('id');
        $role->permissions()->attach($id);
        PermissionAccess::create(['roleid' => $role->id, 'permissionsid' => $id, 'can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => true]);
        $this->actingAs(User::create([
            'name' => 'Uji', 'username' => 'ujiantrian', 'email' => 'uji@example.test',
            'password' => 'password', 'phone' => '081234567890', 'roleid' => $role->id,
        ]));
    }

    protected function tearDown(): void
    {
        foreach ($this->envAsli as $key => [$env, $server]) {
            unset($_ENV[$key], $_SERVER[$key]);
            if ($env !== null) {
                $_ENV[$key] = $env;
            }
            if ($server !== null) {
                $_SERVER[$key] = $server;
            }
        }
        DB::statement('DROP TEMPORARY TABLE IF EXISTS queues_production');
        parent::tearDown();
    }

    private function isi(string $tabel, array $antrian): void
    {
        foreach ($antrian as $number => $waktu) {
            DB::table($tabel)->insert(['number' => $number, 'status' => 'finished', 'created_at' => $waktu, 'updated_at' => $waktu]);
        }
    }

    private function aktifkanSync(): void
    {
        foreach (self::ENV as $key => $value) {
            $_ENV[$key] = $_SERVER[$key] = $value;
        }
    }

    /** API tiruan: menjalankan SQL ke tabel production terpisah */
    private function production(): void
    {
        $this->aktifkanSync();
        DB::statement('CREATE TEMPORARY TABLE queues_production LIKE queues');
        $this->isi('queues_production', [
            'ULT003' => '2026-05-20 07:00:00',
            'ULT001' => '2026-05-20 09:00:00',
            'ULT002' => '2026-01-10 08:00:00',
            'ULT004' => '2024-05-31 23:59:59',
        ]);

        Http::fake(['production.test/*' => function ($request) {
            $this->assertSame('Bearer token-uji', $request->header('Authorization')[0]);
            $this->assertSame('query', $request['action']);
            $this->assertMatchesRegularExpression('/^(select |delete from `queues` where `id` = \?$)/i', $request['sql']);
            $sql = str_replace('`queues`', '`queues_production`', $request['sql']);

            return Http::response(['success' => true, 'data' => str_starts_with($sql, 'delete')
                ? ['affected_rows' => DB::delete($sql, $request['params'])]
                : DB::select($sql, $request['params'])]);
        }]);
    }

    private function ambil(array $param = []): TestResponse
    {
        $columns = array_map(fn ($nama) => [
            'data' => $nama, 'name' => $nama, 'searchable' => $nama === 'DT_RowIndex' ? 'false' : 'true', 'orderable' => $nama === 'DT_RowIndex' ? 'false' : 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ], ['DT_RowIndex', 'number', 'called_at', 'finished_at', 'created_at', 'status']);

        return $this->getJson(route('antrian.getData', $param + ['draw' => 3, 'start' => 0, 'length' => 50, 'columns' => $columns]));
    }

    public static function permintaan(): array
    {
        return [
            'hari ini' => [[], ['ULT001', 'ULT003'], 2],
            'ALL' => [['filter_col_periode' => 'ALL'], ['ULT001', 'ULT003', 'ULT002', 'ULT004'], 4],
            'tahun' => [['filter_col_periode' => '2026'], ['ULT001', 'ULT003', 'ULT002'], 3],
            'tahun + bulan' => [['filter_col_periode' => '2026', 'filter_col_bulan' => '1'], ['ULT002'], 1],
            'urut nomor' => [['filter_col_periode' => 'ALL', 'order' => [['column' => 1, 'dir' => 'asc']]], ['ULT001', 'ULT002', 'ULT003', 'ULT004'], 4],
            'pencarian' => [['filter_col_periode' => 'ALL', 'search' => ['value' => 'ULT004', 'regex' => 'false']], ['ULT004'], 1],
            'halaman kedua' => [['filter_col_periode' => 'ALL', 'start' => 2, 'length' => 2], ['ULT002', 'ULT004'], 4],
        ];
    }

    #[DataProvider('permintaan')]
    public function test_sync_aktif_menampilkan_data_production(array $param, array $harapan, int $jumlah): void
    {
        $this->production();

        $response = $this->ambil($param)->assertOk();

        $this->assertSame($harapan, array_column($response->json('data'), 'number'));
        $this->assertEquals($jumlah, $response->json('recordsFiltered'));
    }

    public function test_sync_mati_menampilkan_data_lokal_tanpa_memanggil_api(): void
    {
        $_ENV['SYNC_TO_PRODUCTION'] = $_SERVER['SYNC_TO_PRODUCTION'] = 'false';
        Http::fake();

        $this->assertSame(['LOKAL1'], array_column($this->ambil()->assertOk()->json('data'), 'number'));
        $this->get(route('antrian.index'))->assertOk()->assertDontSee('Sync Production Aktif');
        Http::assertNothingSent();
    }

    public function test_pilihan_tahun_mengikuti_data_production(): void
    {
        $this->production();

        $response = $this->get(route('antrian.index'))->assertOk()->assertSee('Sync Production Aktif');
        $this->assertSame(['ALL', 2026, 2025, 2024], array_keys($response->viewData('periode_options')));
    }

    public static function gagal(): array
    {
        return [
            'koneksi putus, debug' => [true, null],
            'koneksi putus' => [false, null],
            'token salah' => [false, [['success' => false, 'error' => 'rahasia-internal'], 401]],
            'error database' => [true, [['success' => false, 'error' => 'rahasia-internal'], 500]],
            'bukan JSON' => [false, ['<html>', 200]],
        ];
    }

    /** Data lokal tidak boleh diam-diam menggantikan data production */
    #[DataProvider('gagal')]
    public function test_api_gagal_menampilkan_pesan_bukan_data_lokal(bool $debug, ?array $balasan): void
    {
        config(['app.debug' => $debug]);
        $this->aktifkanSync();
        Http::fake(['production.test/*' => $balasan ? Http::response(...$balasan) : Http::failedConnection()]);

        $response = $this->ambil()->assertOk()->assertJson(['draw' => 3, 'data' => [], 'recordsFiltered' => 0]);
        $this->assertStringContainsString('server production', strtolower($response->json('error')));
        $this->assertStringNotContainsString('rahasia-internal', $response->getContent());

        $this->get(route('antrian.index'))->assertOk();
    }

    public function test_hapus_dan_export_memakai_data_production(): void
    {
        $this->production();

        $path = $this->get(route('antrian.export', ['filter_col_periode' => '2026']))->assertOk()->getFile()->getPathname();
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet()->toArray();
        $this->assertSame(['ULT001', 'ULT003', 'ULT002'], array_column(array_slice($sheet, 1), 1));

        // id production sama dengan id lokal: yang terhapus harus tetap milik production
        $id = Queue::value('id');
        DB::table('queues_production')->where('number', 'ULT002')->update(['id' => $id]);
        $this->deleteJson(route('antrian.destroy', $id))->assertOk()->assertJson(['message' => 'Antrian ULT002 berhasil dihapus.']);
        $this->assertEqualsCanonicalizing(['ULT001', 'ULT003', 'ULT004'], DB::table('queues_production')->pluck('number')->all());
        $this->assertSame(['LOKAL1'], Queue::pluck('number')->all());
    }

    public function test_hapus_dan_export_gagal_saat_production_mati(): void
    {
        $this->aktifkanSync();
        Http::fake(['production.test/*' => Http::failedConnection()]);

        $this->deleteJson(route('antrian.destroy', Queue::value('id')))->assertStatus(502)->assertJsonStructure(['message']);
        $this->get(route('antrian.export'))->assertRedirect()->assertSessionHas('error');
        $this->assertSame(1, Queue::count());
        $this->assertDatabaseCount('log_pengguna', 0);
    }

    public static function penulisan(): array
    {
        return [
            'hapus tanpa filter' => [fn ($db) => $db->table('queues')->delete()],
            'hapus massal' => [fn ($db) => $db->table('queues')->where('id', '>', 0)->delete()],
            'hapus tabel lain' => [fn ($db) => $db->table('users')->where('id', 1)->delete()],
            'ubah' => [fn ($db) => $db->table('queues')->where('id', 1)->update(['status' => 'finished'])],
            'tambah' => [fn ($db) => $db->table('queues')->insert(['number' => 'X'])],
        ];
    }

    #[DataProvider('penulisan')]
    public function test_koneksi_production_menolak_penulisan_lain(\Closure $tulis): void
    {
        $this->aktifkanSync();
        Http::fake();

        try {
            $tulis(DB::connection('production_api'));
            $this->fail('Penulisan seharusnya ditolak');
        } catch (\LogicException|\Illuminate\Database\QueryException $e) {
            $this->assertStringContainsString('tidak menerima perintah tulis', $e->getMessage());
        }
        Http::assertNothingSent();
    }
}
