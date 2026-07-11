<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $paketUnggulan = Paket::take(3)->get();

        return Inertia::render('Home', [
            'paketUnggulan' => $paketUnggulan,
        ]);
    }
}
