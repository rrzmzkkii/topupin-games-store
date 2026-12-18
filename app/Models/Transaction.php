<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'customer_id',
        'kode_transaksi',
        'game',
        'user_id',
        'server_id',
        'nominal',
        'harga',
        'pembayaran',
        'status',
        'expired_at',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'created_at' => 'datetime',
    ];
}