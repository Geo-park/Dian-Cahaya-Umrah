<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PageController extends Controller
{
    public function tentang()
    {
        return Inertia::render('Tentang');
    }

    public function galeri()
    {
        return Inertia::render('Galeri');
    }
}
