<?php

namespace App\Models;

use App\Models\Layanan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusLayanan extends Model
{
    /** @use HasFactory<\Database\Factories\StatusLayananFactory> */
    use HasFactory;
    protected $table = 'status_layanan';
    protected $fillable = [
        'id',
        'nama_status'
    ];

    public function layanan() {
        return $this->hasMany(Layanan::class, 'statuslayananid');
    }
}
