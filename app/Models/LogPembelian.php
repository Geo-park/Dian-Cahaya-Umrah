<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPembelian extends Model
{
    protected $table = 'log_pembelian';

    protected $fillable = ['user_id', 'paket_id', 'waktu_klik'];

    protected function casts(): array
    {
        return [
            'waktu_klik' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}
