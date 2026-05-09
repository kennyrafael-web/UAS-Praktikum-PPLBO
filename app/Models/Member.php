<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    use HasFactory;

    protected $table = 'members';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'member_id', 'email', 'password', 'nama', 
        'nomor_telepon', 'alamat', 'jenis_membership', 'status'
    ];

    protected $hidden = ['password'];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function latihans()
    {
        return $this->hasMany(Latihan::class);
    }
}