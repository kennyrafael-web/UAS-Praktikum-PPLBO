<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasGym extends Model
{
    use HasFactory;

    protected $table = 'kelas_gyms';
    protected $fillable = ['kelas_id', 'nama_kelas', 'jadwal', 'trainer_id', 'kapasitas', 'deskripsi'];

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}