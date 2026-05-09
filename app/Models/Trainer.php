<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = ['trainer_id', 'nama', 'spesialisasi', 'email', 'no_telp'];

    public function kelasGyms()
    {
        return $this->hasMany(KelasGym::class);
    }
}