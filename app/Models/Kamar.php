<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';
    protected $fillable = ['nomor_kamar', 'tipe', 'harga_per_bulan', 'status', 'foto', 'fasilitas_id'];

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class);
    }

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class);
    }
}
