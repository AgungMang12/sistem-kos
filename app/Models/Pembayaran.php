<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $fillable = ['penghuni_id', 'tanggal_bayar', 'bulan_bayar', 'jumlah_bayar', 'status_bayar', 'keterangan'];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
}
