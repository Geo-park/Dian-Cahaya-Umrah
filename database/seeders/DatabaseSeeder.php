<?php

namespace Database\Seeders;

use App\Models\Paket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'email'    => 'admin@diancahaya.travel',
            'no_hp'    => '081234567890',
            'alamat'   => 'Jl. HR Rasuna Said Kav.22, Kuningan Timur, Jakarta Selatan',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // 7 Paket Umroh
        $paketList = [
            ['nama_paket' => 'Umrah Meriah',                            'deskripsi' => 'Rp 37,5 juta'],
            ['nama_paket' => 'Umrah Millenials',                        'deskripsi' => 'Rp 30,5 juta'],
            ['nama_paket' => 'Umrah Ramadhan - Awal Ramadhan',          'deskripsi' => 'Rp 40 juta'],
            ['nama_paket' => 'Umrah Ramadhan - Nuzulul Quran',          'deskripsi' => 'Rp 42 juta'],
            ['nama_paket' => 'Umrah Ramadhan - Lailatul Qadar & Idul Fitri', 'deskripsi' => 'Rp 47 juta'],
            ['nama_paket' => 'Umroh 9 Hari (September/November)',        'deskripsi' => 'Rp 30,5 juta'],
            ['nama_paket' => 'Umroh 12 Hari (September/November)',       'deskripsi' => 'Rp 34,5 juta'],
        ];

        foreach ($paketList as $item) {
            Paket::create([
                'nama_paket' => $item['nama_paket'],
                'slug'       => Str::slug($item['nama_paket']),
                'deskripsi'  => $item['deskripsi'],
            ]);
        }
    }
}
