<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Latihan extends Model
{
    use HasFactory;

    protected $table = 'latihans';
    protected $fillable = ['latihan_id', 'member_id', 'nama_latihan', 'kelompok_otot', 'beban', 'jumlah_set', 'jumlah_rep', 'tanggal_latihan', 'catatan'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}