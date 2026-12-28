<?php

namespace App\Models;

use App\Models\JadwalKegiatan;
use App\Models\Role; // Tambahkan ini jika belum ada
use App\Models\Layanan;
use App\Models\LayananULT;
use App\Models\PengajuanAudiensi;

use App\Notifications\EmailVerificationNotification;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Http\Request;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    public const ROLE_SUPERADMIN = 1;

    /**
     * Data yang bisa ditransfer: tabel => [kolom pemilik, label]. Log aktivitas dan history hapus sengaja
     * tidak ada di sini karena mencatat pelaku sebenarnya.
     */
    public const DATA_TRANSFER = [
        'layanan_ult' => ['userid', 'Layanan ULT'],
        'pengaduan' => ['userid', 'Layanan Informasi'],
        'penerimaan_berkas_non_ult' => ['userid', 'Berkas Non ULT'],
        'pengajuan_audiensi' => ['userid', 'Pengajuan Audiensi'],
        'rekapitulasi_audiensi' => ['userid', 'Rekapitulasi Audiensi'],
        'notulensi_rapat' => ['user_id', 'Notulensi Rapat'],
        'jadwal_kegiatan' => ['userid', 'Jadwal Kegiatan LLDIKTI'],
        'jadwal_kegiatan_pimpinan' => ['userid', 'Jadwal Kegiatan Pimpinan'],
        'buku_register_pelayanan_informasi_publik' => ['userid', 'Buku Register'],
        'notifications' => ['userid', 'Notifikasi'],
        'counters' => ['userid', 'Loket'],
    ];

    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'roleid',
        'name',
        'email',
        'username',
        'password',
        'phone',
        'role',
        'foto',
        'status_account'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function fotoPath(): string
    {
        return 'foto_profiles/'.$this->foto;
    }

    /** URL foto profil, null jika belum ada. Parameter v memperbarui cache saat foto diganti. */
    public function fotoUrl(): ?string
    {
        return $this->foto && Storage::disk('public')->exists($this->fotoPath())
            ? route('foto-profil', [$this, 'v' => crc32($this->foto)])
            : null;
    }

    public function logPengguna(
        Request $request,
        String $aktivitas,
        String $keterangan = null
    ) {
        LogPengguna::create([
            'userid' => auth()->id(),
            'aktivitas' => $aktivitas,
            'ip_address' => $request->realIp(),
            'lokasi' => $request->ipLocation(),
            'user_agent' => $request->userAgent(),
            'keterangan' => $keterangan,
        ]);
    }

    public function changePassword($newPassword) {
        $this->password = Hash::make($newPassword);
        $this->save();
    }

    public function jadwal_kegiatan() {
        return $this->hasMany(JadwalKegiatan::class, 'userid');
    }

    public function roles(){
        return $this->belongsTo(Role::class, 'roleid');
    }

    public function isSuperadmin(): bool
    {
        return (int) $this->roleid === self::ROLE_SUPERADMIN;
    }

    public function hasPermission($permission) {
        if (!$this->roles) return false;
        return $this->roles->permissions->contains('group_name', $permission);
    }

    /** Menu yang tampil di dashboard untuk role pengguna ini */
    public function dashboardTampil(): array
    {
        return PermissionAccess::with('permission')
            ->where('roleid', $this->roleid)
            ->where('can_view_dashboard', true)
            ->get()
            ->pluck('permission.group_name')
            ->filter(fn ($menu) => $this->hasPermission($menu))
            ->values()
            ->all();
    }

    /** Id semua pengguna yang masih punya data untuk ditransfer */
    public static function idPemilikData(): Collection
    {
        return collect(self::DATA_TRANSFER)
            ->map(fn ($item, $table) => DB::table($table)->select("{$item[0]} as id")->distinct())
            ->reduce(fn ($gabungan, $query) => $gabungan ? $gabungan->union($query) : $query)
            ->pluck('id');
    }

    public function getPermissionAccess($permissionGroupName) {
        // Check if user has the permission
        if (!$this->roles) {
            return (object)[
                'has_permission' => false,
                'can_create' => false,
                'can_show' => false,
                'can_update' => false,
                'can_delete' => false,
                'can_update_status_penerimaan_berkas' => false,
                'can_sign_pegawai' => false,
            ];
        }

        $permission = $this->roles->permissions->firstWhere('group_name', $permissionGroupName);
        
        if (!$permission) {
            return (object)[
                'has_permission' => false,
                'can_create' => false,
                'can_show' => false,
                'can_update' => false,
                'can_delete' => false,
                'can_update_status_penerimaan_berkas' => false,
                'can_sign_pegawai' => false,
            ];
        }

        // Get permission access from permission_accesses table
        // Now using BOTH roleid AND permissionsid for specific role access
        $permissionAccess = \App\Models\PermissionAccess::where('roleid', $this->roles->id)
            ->where('permissionsid', $permission->id)
            ->first();

        return (object)[
            'has_permission' => true,
            'can_create' => $permissionAccess?->can_create ?? false,
            'can_show' => $permissionAccess?->can_show ?? false,
            'can_update' => $permissionAccess?->can_update ?? false,
            'can_delete' => $permissionAccess?->can_delete ?? false,
            'can_update_status_penerimaan_berkas' => $permissionAccess?->can_update_status_penerimaan_berkas ?? false,
            'can_sign_pegawai' => $permissionAccess?->can_sign_pegawai ?? false,
        ];
    }

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class, 'userid');
    }

    public function layananULT() {
        return $this->hasMany(LayananULT::class, 'userid');
    }

    public function pengajuan_audiensi () {
        return $this->hasMany(PengajuanAudiensi::class, 'userid');
    }

    public function counter () {
        return $this->belongsTo(Counter::class, 'userid');
    }

    public function notifications() {
        return $this->hasMany(Notifications::class, 'userid');
    }
    
    public function sendEmailVerificationNotification()
    {
        $this->notify(new EmailVerificationNotification);
    }

    public function rekap_audiensi() {
        return $this->hasMany(RekapitulasiAudiensi::class, 'userid');
    }
    public function buku_register() {
        return $this->hasMany(BukuRegisterPelayananInformasiPublik::class, 'userid');
    }

    public function penerimaan_berkas_non_ult() {
        return $this->hasMany(PenerimaanBerkasNonULT::class, 'userid');
    }

    public function history_hapus_layanan() {
        return $this->hasMany(HistoryHapusLayanan::class, 'userid');
    }

    public function notulensi_rapat() {
        return $this->hasMany(NotulensiRapat::class, 'user_id');
    }
}
