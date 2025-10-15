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
    public function buku_register_pelayanan_informasi_publik() {
        return $this->hasMany(BukuRegisterPelayananInformasiPublik::class, 'userid');
    }
}
