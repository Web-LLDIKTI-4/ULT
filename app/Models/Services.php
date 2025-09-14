<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $table = 'services';
    protected $fillable = ['name', 'prefix', 'padding', 'is_active'];

    public function counter() {
        return $this->hasMany(Counter::class, 'serviceid');
    }
}
