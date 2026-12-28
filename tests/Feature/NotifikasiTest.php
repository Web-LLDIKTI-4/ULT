<?php

namespace Tests\Feature;

use App\Events\NewNotification;
use App\Models\Notifications;
use App\Models\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::where('roleid', User::ROLE_SUPERADMIN)->firstOrFail();
        $this->actingAs($this->admin);
    }

    private function notifikasi(?User $user = null, string $title = 'Judul'): Notifications
    {
        return Notifications::create(['userid' => ($user ?? $this->admin)->id, 'route' => '/ult', 'title' => $title, 'message' => 'Isi']);
    }

    public function test_polling_hanya_mengirim_notifikasi_yang_belum_pernah_diambil(): void
    {
        $lama = $this->notifikasi();
        $baru = $this->notifikasi();
        $this->notifikasi(User::whereKeyNot($this->admin->id)->firstOrFail());

        $this->getJson("/notifications/check-new?after_id={$lama->id}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $baru->id)
            ->assertJsonPath('last_id', $baru->id)
            ->assertJsonPath('unread_count', 2);

        // Polling berikutnya kosong, jadi suara tidak berulang
        $this->getJson("/notifications/check-new?after_id={$baru->id}")->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_halaman_lama_yang_masih_memakai_timestamp_tidak_menerima_ulang(): void
    {
        $this->notifikasi();

        $this->getJson('/notifications/check-new?timestamp=0')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_lonceng_memuat_id_terakhir(): void
    {
        $terakhir = $this->notifikasi();

        $this->get('/dashboard')->assertOk()
            ->assertSee('data-last-id="'.$terakhir->id.'"', false)
            ->assertSee('js/notification.js', false);
    }

    public function test_channel_realtime_hanya_untuk_pemiliknya(): void
    {
        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'key',
            'broadcasting.connections.reverb.secret' => 'secret',
            'broadcasting.connections.reverb.app_id' => 'id',
        ]);
        require base_path('routes/channels.php');

        $auth = fn (string $id) => $this->postJson('/broadcasting/auth', ['socket_id' => '1.1', 'channel_name' => "private-user.$id"]);

        $auth($this->admin->id)->assertOk()->assertJsonStructure(['auth']);
        $auth($this->admin->id + 1)->assertForbidden();
        $auth('abc')->assertForbidden();

        $this->assertInstanceOf(PrivateChannel::class, (new NewNotification($this->admin->id, '/ult', 'Judul', 'Isi'))->broadcastOn());
    }
}
