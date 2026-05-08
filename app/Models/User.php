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

use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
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

    public function hasPermission($permission) {
        if (!$this->roles) return false;
        return $this->roles->permissions->contains('group_name', $permission);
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
