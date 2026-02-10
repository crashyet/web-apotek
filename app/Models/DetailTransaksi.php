<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $fillable = [
        'qty',
        'subtotal',
        'obat_id',
        'transaksi_id',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
