<?php

namespace App\Models;

use App\Models\JadwalKegiatan;
use App\Models\Role; // Tambahkan ini jika belum ada
use App\Models\Layanan;
use App\Models\LayananULT;
use App\Models\PengajuanAudiensi;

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
}
