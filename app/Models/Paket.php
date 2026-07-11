<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = ['nama_paket', 'slug', 'deskripsi'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($paket) {
            if (empty($paket->slug)) {
                $paket->slug = Str::slug($paket->nama_paket);
            }
        });
    }

    public function logPembelian()
    {
        return $this->hasMany(LogPembelian::class);
    }
}
