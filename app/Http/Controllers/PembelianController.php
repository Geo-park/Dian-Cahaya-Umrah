<?php

namespace App\Http\Controllers;

use App\Models\LogPembelian;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembelianController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_id' => ['required', 'exists:paket,id'],
        ]);

        $paket = Paket::findOrFail($validated['paket_id']);

        LogPembelian::create([
            'user_id' => Auth::id(),
            'paket_id' => $paket->id,
            'waktu_klik' => now(),
        ]);

        $pesan = "Halo, saya {$request->user()->email} mau membeli paket {$paket->nama_paket}";
        $waUrl = 'https://wa.me/6281234567890?text=' . urlencode($pesan);

        return back()->with('redirect_wa', $waUrl);
    }
}
