<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';
    protected $fillable = ['pendaftaran_id', 'member_id', 'kelas_id', 'tanggal_daftar', 'status'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function kelasGym()
    {
        return $this->belongsTo(KelasGym::class, 'kelas_id');
    }
}