<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Inertia\Inertia;

class PaketController extends Controller
{
    public function index()
    {
        return Inertia::render('Paket/Index', [
            'paket' => Paket::all(),
        ]);
    }

    public function show(string $slug)
    {
        $paket = Paket::where('slug', $slug)->firstOrFail();

        return Inertia::render('Paket/Show', [
            'paket' => $paket,
        ]);
    }
}
