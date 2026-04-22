<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
     protected $fillable = [
        'pelanggan_id',
        'service_id',
        'berat',
        'total_harga',
        'tanggal_masuk',
        'tanggal_selesai',
        'status',
        'catatan',
        
    ];

        public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
}

public function service()
{
    return $this->belongsTo(Service::class, 'service_id');
}
}
