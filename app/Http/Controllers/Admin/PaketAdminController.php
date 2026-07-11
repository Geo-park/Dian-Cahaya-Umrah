<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PaketAdminController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Paket/Index', [
            'paket' => Paket::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Paket/Form', ['paket' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_paket' => ['required', 'string', 'max:255'],
            'deskripsi'  => ['required', 'string', 'max:255'],
        ]);

        $data['slug'] = Str::slug($data['nama_paket']);
        Paket::create($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        return Inertia::render('Admin/Paket/Form', ['paket' => $paket]);
    }

    public function update(Request $request, Paket $paket)
    {
        $data = $request->validate([
            'nama_paket' => ['required', 'string', 'max:255'],
            'deskripsi'  => ['required', 'string', 'max:255'],
        ]);

        $data['slug'] = Str::slug($data['nama_paket']);
        $paket->update($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diupdate.');
    }
}
