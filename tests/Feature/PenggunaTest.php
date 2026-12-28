<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\HistoryHapusLayanan;
use App\Models\JadwalKegiatanPimpinan;
use App\Models\LogPengguna;
use App\Models\Notifications;
use App\Models\NotulensiRapat;
use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role, string $nama): User
    {
        return User::create([
            'name' => $nama,
            'username' => str()->random(8),
            'email' => str()->random(8).'@example.test',
            'password' => 'password', 'phone' => '0800000000',
            'roleid' => Role::where('jenis_role', $role)->value('id'),
        ]);
    }

    private function beriAksesPengguna(User $user, bool $canUpdate, bool $canDelete = false): User
    {
        $id = Permissions::where('group_name', 'manage-users')->value('id');
        $user->roles->permissions()->syncWithoutDetaching([$id]);
        PermissionAccess::updateOrCreate(
            ['roleid' => $user->roleid, 'permissionsid' => $id],
            ['can_show' => true, 'can_create' => false, 'can_update' => $canUpdate, 'can_delete' => $canDelete],
        );

        return $user->fresh();
    }

    private function buatData(User $user): void
    {
        NotulensiRapat::forceCreate(['user_id' => $user->id, 'nama_rapat' => 'Rapat', 'tanggal_rapat' => '2026-01-01', 'nama_pemimpin_rapat' => 'A', 'peserta_rapat' => 'B', 'deskripsi' => 'C', 'updated_at' => '2026-01-02 00:00:00']);
        JadwalKegiatanPimpinan::create(['userid' => $user->id, 'tanggal_mulai_acara' => '2026-01-01 08:00:00', 'tanggal_selesai_acara' => '2026-01-01 09:00:00', 'nama_kegiatan' => 'K', 'tempat_kegiatan' => 'T', 'keterangan' => 'X']);
        Notifications::create(['userid' => $user->id, 'route' => 'dashboard.index', 'title' => 'T', 'message' => 'M', 'is_read' => false]);
        Counter::create(['userid' => $user->id, 'name' => 'Loket '.$user->name, 'is_active' => true]);
        HistoryHapusLayanan::create(['userid' => $user->id, 'layanan' => 'ULT', 'kategori_tamu_pelapor' => 'A', 'jenis_layanan' => 'B', 'klasifikasi_layanan' => 'C', 'tim_kerja' => 'D', 'nama' => 'E', 'asal' => 'F', 'tanggal_layanan' => '2026-01-01', 'alasan_hapus' => 'G', 'tanggal_hapus' => '2026-01-01']);
        LogPengguna::create(['userid' => $user->id, 'aktivitas' => 'Masuk', 'ip_address' => '127.0.0.1', 'lokasi' => '-', 'user_agent' => '-', 'keterangan' => '-']);
    }

    public function test_semua_data_pindah_kecuali_catatan_audit(): void
    {
        [$asal, $tujuan, $lain] = [$this->user('OPERATOR KEGIATAN', 'Asal'), $this->user('OPERATOR KEGIATAN', 'Tujuan'), $this->user('OPERATOR KEGIATAN', 'Lain')];
        $this->buatData($asal);
        $this->buatData($lain);
        $this->actingAs($this->user('SUPERADMIN', 'Admin'));

        $this->get(route('users.index'))->assertOk()->assertSee('modalTransferData');
        $this->getJson(route('users.transferSummary', $asal))->assertOk()->assertJsonCount(4, 'data')->assertJsonFragment(['label' => 'Loket', 'jumlah' => 1]);
        $this->post(route('users.transfer', $asal), ['tujuan' => $tujuan->id])->assertSessionHas('success');

        foreach (['notulensi_rapat' => 'user_id', 'jadwal_kegiatan_pimpinan' => 'userid', 'notifications' => 'userid', 'counters' => 'userid'] as $table => $column) {
            $this->assertSame([0, 1, 1], array_map(fn ($u) => DB::table($table)->where($column, $u->id)->count(), [$asal, $tujuan, $lain]), $table);
        }
        $this->assertSame('2026-01-02 00:00:00', (string) DB::table('notulensi_rapat')->where('user_id', $tujuan->id)->value('updated_at'));
        $this->assertSame(1, HistoryHapusLayanan::where('userid', $asal->id)->count());
        $this->assertSame(1, LogPengguna::where('userid', $asal->id)->count());
        $this->assertStringContainsString("(ID {$asal->id}) ke Tujuan (ID {$tujuan->id})", LogPengguna::where('aktivitas', 'Transfer Data Pengguna')->value('keterangan'));

        // Transfer kedua tidak punya data lagi
        $this->post(route('users.transfer', $asal), ['tujuan' => $tujuan->id])->assertSessionHas('error');
    }

    public function test_loket_tidak_dobel_jika_tujuan_sudah_punya(): void
    {
        [$asal, $tujuan] = [$this->user('OPERATOR KEGIATAN', 'Asal'), $this->user('OPERATOR KEGIATAN', 'Tujuan')];
        $this->buatData($asal);
        $this->buatData($tujuan);

        $this->actingAs($this->user('SUPERADMIN', 'Admin'))
            ->post(route('users.transfer', $asal), ['tujuan' => $tujuan->id]);

        $this->assertStringContainsString('Loket tidak dipindahkan', session('success'));
        $this->assertSame(1, Counter::where('userid', $asal->id)->count());
        $this->assertSame(1, Counter::where('userid', $tujuan->id)->count());
        $this->assertSame(2, NotulensiRapat::where('user_id', $tujuan->id)->count());
    }

    public function test_validasi_tujuan(): void
    {
        $asal = $this->user('OPERATOR KEGIATAN', 'Asal');
        $this->actingAs($this->user('SUPERADMIN', 'Admin'));

        foreach ([null, $asal->id, 999999, 'abc'] as $tujuan) {
            $this->post(route('users.transfer', $asal), ['tujuan' => $tujuan])->assertSessionHasErrors('tujuan');
        }
    }

    public function test_tujuan_hanya_role_yang_sama_dan_bukan_pengguna_asal(): void
    {
        [$asal, $sama, $beda] = [$this->user('OPERATOR KEGIATAN', 'Asal'), $this->user('OPERATOR KEGIATAN', 'Sama'), $this->user('OPERATOR ULT', 'Beda')];
        $this->buatData($asal);
        $this->actingAs($this->user('SUPERADMIN', 'Admin'));

        $tujuan = collect($this->getJson(route('users.transferSummary', $asal))->assertJson(['role' => 'OPERATOR KEGIATAN'])->json('tujuan'))->pluck('id');
        $this->assertContains($sama->id, $tujuan);
        $this->assertNotContains($asal->id, $tujuan);
        $this->assertSame(['OPERATOR KEGIATAN'], User::with('roles')->findMany($tujuan)->pluck('roles.jenis_role')->unique()->values()->all());

        // Dikirim langsung tanpa lewat form tetap ditolak
        $this->post(route('users.transfer', $asal), ['tujuan' => $beda->id])->assertSessionHasErrors(['tujuan' => 'Pengguna tujuan harus memiliki role yang sama dengan pengguna asal.']);
        $this->assertSame(1, NotulensiRapat::where('user_id', $asal->id)->count());
    }

    public function test_tombol_transfer_nonaktif_jika_tidak_ada_data(): void
    {
        [$ada, $kosong] = [$this->user('OPERATOR KEGIATAN', 'Punya Data'), $this->user('OPERATOR KEGIATAN', 'Tanpa Data')];
        $this->buatData($ada);
        $this->actingAs($this->user('SUPERADMIN', 'Admin'));

        $aksi = collect($this->getJson(route('users.getData').'?draw=1&start=0&length=100')->assertOk()->json('data'))->pluck('action', 'id');
        $this->assertStringContainsString('btn-transfer-data', $aksi[$ada->id]);
        $this->assertStringNotContainsString('btn-transfer-data', $aksi[$kosong->id]);
        $this->assertStringContainsString('disabled', $aksi[$kosong->id]);
        $this->assertStringContainsString('Tanpa Data tidak memiliki data untuk ditransfer.', $aksi[$kosong->id]);
    }

    public function test_hak_akses_transfer(): void
    {
        [$asal, $tujuan, $admin] = [$this->user('OPERATOR KEGIATAN', 'Asal'), $this->user('OPERATOR KEGIATAN', 'Tujuan'), $this->user('SUPERADMIN', 'Admin')];
        $this->buatData($asal);
        $kabag = $this->user('KABAG', 'Kabag');
        $kirim = fn (User $dari) => $this->post(route('users.transfer', $dari), ['tujuan' => $tujuan->id]);

        $this->actingAs($kabag);
        $kirim($asal)->assertForbidden();

        // Hanya baca
        $this->actingAs($this->beriAksesPengguna($kabag, false));
        $kirim($asal)->assertForbidden();
        $this->getJson(route('users.transferSummary', $asal))->assertForbidden();
        $this->assertStringNotContainsString('btn-transfer-data', $this->getJson(route('users.getData').'?draw=1&start=0&length=50')->assertOk()->getContent());

        // Boleh ubah, tetapi bukan data Superadmin
        $this->actingAs($this->beriAksesPengguna($kabag, true));
        $kirim($admin)->assertForbidden();
        $kirim($asal)->assertSessionHas('success');
    }

    public function test_hapus_pengguna_berhasil_dan_tercatat(): void
    {
        $target = $this->user('OPERATOR KEGIATAN', 'Target');
        $admin = $this->user('SUPERADMIN', 'Admin');
        $this->actingAs($admin);

        $this->delete(route('users.destroy', $target->id))->assertRedirect()->assertSessionHas('success');
        $this->assertModelMissing($target);
        $this->assertDatabaseHas('log_pengguna', ['userid' => $admin->id, 'keterangan' => 'Berhasil menghapus pengguna: Target']);

        $this->delete(route('users.destroy', $admin->id))->assertSessionHas('error');
        $this->assertModelExists($admin);
    }

    public function test_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $kabag = $this->beriAksesPengguna($this->user('KABAG', 'Kabag'), true, true);

        $this->actingAs($kabag)->delete(route('users.destroy', $kabag->id))->assertSessionHas('error', 'Tidak dapat menghapus akun sendiri.');
        $this->assertModelExists($kabag);
    }

    /** Gagal jika ada tabel baru milik pengguna yang belum diputuskan ikut transfer atau tidak */
    public function test_semua_tabel_milik_pengguna_sudah_tercakup(): void
    {
        $terhubung = collect(Schema::getTables())
            ->pluck('name')
            ->filter(fn ($table) => collect(Schema::getForeignKeys($table))->contains('foreign_table', 'users'))
            ->sort()->values()->all();

        $tercakup = User::DATA_TRANSFER;

        $this->assertSame(collect(array_keys($tercakup))->merge(['log_pengguna', 'history_hapus_layanan'])->sort()->values()->all(), $terhubung);
    }
}
