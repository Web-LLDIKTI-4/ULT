<?php

namespace Tests\Feature;

use App\Exports\layananULTExport;
use App\Imports\layananULTImport;
use App\Models\HistoryHapusLayanan;
use App\Models\JenisLayanan;
use App\Models\KategoriTamu;
use App\Models\KlasifikasiLayanan;
use App\Models\LayananULT;
use App\Models\PergururanTinggi;
use App\Models\Role;
use App\Models\StandarPelayanan;
use App\Models\StatusTindakLanjut;
use App\Models\TimKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class LayananUltFormTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private KlasifikasiLayanan $klasifikasi;

    private StandarPelayanan $standar;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->klasifikasi = KlasifikasiLayanan::first();
        $this->standar = StandarPelayanan::create(['nama' => 'Standar Legalisir Ijazah']);
        PergururanTinggi::create(['kode_pt' => '041001', 'nama_pt' => 'Universitas Contoh', 'jenis_pt' => 'Universitas', 'domisili' => 'Bandung', 'provinsi' => 'Jawa Barat']);

        $this->actingAs(User::create([
            'name' => 'Admin', 'username' => 'admin-ult', 'email' => 'admin-ult@example.test', 'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', 'ADMIN PENGADUAN DAN ULT')->value('id'),
        ]));
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'jenislayananid' => JenisLayanan::where('id', '!=', 1)->value('id'),
            'kategoritamuid' => KategoriTamu::value('id'),
            'pilihan_layanan' => ["klasifikasi:{$this->klasifikasi->id}", "standar:{$this->standar->id}"],
            'tim_kerja' => [TimKerja::value('id')],
            'tanggal' => now()->format('Y-m-d\TH:i'),
            'nama' => 'Budi',
            'jenis_asal' => 'eksternal',
            'asal' => 'PT Maju Jaya',
            'deskripsi_layanan' => 'x',
            'statustindaklanjutid' => StatusTindakLanjut::value('id'),
            'deskripsi_tindaklanjut' => 'x',
        ], $override);
    }

    public function test_form_menampilkan_pilihan_per_kategori_dan_note(): void
    {
        $this->get(route('ult.create'))->assertOk()
            ->assertSee('Klasifikasi Layanan dan Standar Pelayanan Publik')
            ->assertSee('data-value="klasifikasi:'.$this->klasifikasi->id.'"', false)
            ->assertSee('data-value="standar:'.$this->standar->id.'"', false)
            ->assertSee('041001 - Universitas Contoh');
    }

    public function test_simpan_eksternal_dan_pengingat_skm_muncul_sekali(): void
    {
        $this->post(route('ult.store'), $this->payload(['kode_pt' => '041001']))
            ->assertSessionHasNoErrors()->assertRedirect(route('ult.index'));

        $layanan = LayananULT::firstOrFail();
        $this->assertSame(['eksternal', 'PT Maju Jaya', null], [$layanan->jenis_asal, $layanan->asal, $layanan->kode_pt]);
        $this->assertSame([$this->klasifikasi->id], $layanan->klasifikasi_layanan->pluck('id')->all());
        $this->assertSame([$this->standar->id], $layanan->standar_pelayanan->pluck('id')->all());

        $this->get(route('ult.index'))->assertSee('modalReminderSkm')->assertSee('Survei Kepuasan Masyarakat');
        $this->get(route('ult.index'))->assertDontSee('modalReminderSkm');
    }

    public function test_internal_menyimpan_kode_pt_dan_nama_pt_dari_master(): void
    {
        $this->post(route('ult.store'), $this->payload(['jenis_asal' => 'internal', 'kode_pt' => '041001', 'asal' => 'dipalsukan']))->assertSessionHasNoErrors();

        $layanan = LayananULT::firstOrFail();
        $this->assertSame(['internal', 'Universitas Contoh', '041001'], [$layanan->jenis_asal, $layanan->asal, $layanan->kode_pt]);
        $this->get(route('ult.show', $layanan->id))->assertOk()->assertSee('041001')->assertSee('Standar Legalisir Ijazah');
        $this->get(route('ult.edit', $layanan->id))->assertOk()->assertSee('value="041001" selected', false);
    }

    public function test_validasi_asal_dan_klasifikasi(): void
    {
        $kirim = fn (array $o) => $this->post(route('ult.store'), $this->payload($o));

        $kirim(['jenis_asal' => null])->assertSessionHasErrors('jenis_asal');
        $kirim(['jenis_asal' => 'lain'])->assertSessionHasErrors('jenis_asal');
        $kirim(['jenis_asal' => 'internal'])->assertSessionHasErrors('kode_pt');
        $kirim(['jenis_asal' => 'internal', 'kode_pt' => '999'])->assertSessionHasErrors('kode_pt');
        $kirim(['asal' => ''])->assertSessionHasErrors('asal');
        $kirim(['pilihan_layanan' => []])->assertSessionHasErrors('pilihan_layanan');
        $kirim(['pilihan_layanan' => 'klasifikasi:1'])->assertSessionHasErrors('pilihan_layanan');
        $kirim(['pilihan_layanan' => ['1']])->assertSessionHasErrors('pilihan_layanan.0');
        $kirim(['pilihan_layanan' => ['standar:99999']])->assertSessionHasErrors('standar_pelayanan.0');
        $this->assertSame(0, LayananULT::count());
    }

    public function test_hanya_standar_pelayanan_tampil_di_daftar_pencarian_dan_riwayat_hapus(): void
    {
        $this->post(route('ult.store'), $this->payload(['pilihan_layanan' => ["standar:{$this->standar->id}"]]))->assertSessionHasNoErrors();
        $layanan = LayananULT::firstOrFail();

        $kolom = 'columns[0][data]=klasifikasi_layanan&columns[0][name]=klasifikasi_layanan&columns[0][searchable]=true&columns[0][orderable]=true';
        $cari = function (string $kata) use ($kolom) {
            $this->app->forgetInstance('datatables.request'); // singleton menyimpan request sebelumnya

            return $this->getJson(route('ult.getData')."?draw=1&start=0&length=10&$kolom&search[value]=$kata")->assertOk()->json('data');
        };
        $this->assertSame('Standar Legalisir Ijazah', $cari('Legalisir')[0]['klasifikasi_layanan']);
        $this->assertCount(0, $cari('tidakada'));

        $this->delete(route('standar-pelayanan.destroy', $this->standar->id))->assertForbidden();
        $this->actingAs(User::where('roleid', 1)->firstOrFail())
            ->delete(route('standar-pelayanan.destroy', $this->standar->id))->assertSessionHas('error');
        $this->assertModelExists($this->standar);

        // Superadmin hanya bisa melihat layanan ULT
        $this->delete(route('ult.destroy', $layanan->id), ['alasan_hapus' => 'uji'])->assertForbidden();
        $this->actingAs(User::whereRelation('roles', 'jenis_role', 'OPERATOR ULT')->firstOrFail())
            ->delete(route('ult.destroy', $layanan->id), ['alasan_hapus' => 'uji']);
        $this->assertSame('Standar Legalisir Ijazah', HistoryHapusLayanan::firstOrFail()->klasifikasi_layanan);
    }

    public function test_data_lama_dibuka_sebagai_eksternal_dan_update_menyinkronkan_pilihan(): void
    {
        $this->post(route('ult.store'), $this->payload());
        $layanan = LayananULT::firstOrFail();
        $layanan->update(['jenis_asal' => null]);

        $this->get(route('ult.edit', $layanan->id))->assertOk()
            ->assertSeeInOrder(['id="jenis_asal_eksternal"', 'checked', 'Eksternal'], false)->assertSee('PT Maju Jaya');

        $this->put(route('ult.update', $layanan->id), $this->payload([
            'pilihan_layanan' => ["klasifikasi:{$this->klasifikasi->id}"], 'jenis_asal' => 'internal', 'kode_pt' => '041001',
        ]))->assertSessionHasNoErrors();

        $layanan->refresh();
        $this->assertCount(0, $layanan->standar_pelayanan);
        $this->assertSame('Universitas Contoh', $layanan->asal);
    }

    public function test_hasil_export_bisa_diimpor_kembali(): void
    {
        Storage::fake('local');
        $this->post(route('ult.store'), $this->payload(['jenis_asal' => 'internal', 'kode_pt' => '041001']))->assertSessionHasNoErrors();

        $path = (new layananULTExport(['query' => 'Legalisir']))->toFile();
        Storage::disk('local')->put('ult.xlsx', file_get_contents($path));
        unlink($path);
        LayananULT::query()->delete();
        Excel::import(new layananULTImport(auth()->id()), 'ult.xlsx', 'local');

        $layanan = LayananULT::firstOrFail();
        $this->assertSame(['internal', 'Universitas Contoh', '041001'], [$layanan->jenis_asal, $layanan->asal, $layanan->kode_pt]);
        $this->assertCount(1, $layanan->klasifikasi_layanan);
        $this->assertCount(1, $layanan->standar_pelayanan);
    }

    public function test_import_lewat_halaman_melaporkan_berhasil(): void
    {
        $this->post(route('ult.store'), $this->payload())->assertSessionHasNoErrors();
        $path = (new layananULTExport)->toFile();

        $this->post(route('ult.import'), ['file' => new UploadedFile($path, 'ult.xlsx', null, null, true)], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->assertOk()->assertJson(['success' => true, 'imported_count' => 1]);
        $this->assertSame(2, LayananULT::count());
    }

    /** Export dibaca bertahap: semua baris ikut, tanpa memuat tanda tangan, dan teks tidak jadi rumus */
    public function test_export_data_besar_hemat_memori_dan_lengkap(): void
    {
        $this->post(route('ult.store'), $this->payload())->assertSessionHasNoErrors();
        $dasar = collect(LayananULT::firstOrFail()->getAttributes())->except('id')->all();
        LayananULT::query()->delete();

        foreach (range(0, 5) as $kelompok) {
            LayananULT::insert(array_map(fn ($i) => [
                'nama' => 'Tamu '.($kelompok * 100 + $i),
                'asal' => '=1+1',
                'deskripsi_layanan' => "Baris <1> & \"2\"\x0B\nbaru",
            ] + $dasar, range(1, 100)));
        }
        LayananULT::query()->update(['signature_tamu' => DB::raw("REPEAT('A', 60000)")]);

        gc_collect_cycles();
        memory_reset_peak_usage();
        $awal = memory_get_usage();
        $path = (new layananULTExport)->toFile();
        $this->assertLessThan(20 * 1024 * 1024, memory_get_peak_usage() - $awal);

        // Cukup baca kolom H-J agar test tetap ringan
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        $reader->setReadFilter(new class implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter
        {
            public function readCell($columnAddress, $row, $worksheetName = '')
            {
                return in_array($columnAddress, ['H', 'I', 'J'], true);
            }
        });
        $workbook = $reader->load($path);
        $sheet = $workbook->getActiveSheet();
        unlink($path);
        $this->assertSame(601, $sheet->getHighestRow());
        $this->assertCount(600, array_unique(array_column($sheet->rangeToArray('H2:H601'), 0)));
        $this->assertSame('Tamu 600', (string) $sheet->getCell('H2')->getValue());
        $this->assertSame('=1+1', (string) $sheet->getCell('I2')->getValue());
        $this->assertFalse($sheet->getCell('I2')->isFormula());
        $this->assertSame("Baris <1> & \"2\"\nbaru", (string) $sheet->getCell('J2')->getValue());

        $workbook->disconnectWorksheets();

        $response = $this->get(route('ult.export'))->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        unlink($response->baseResponse->getFile()->getPathname());
    }
}
