<?php

namespace App\Http\Controllers;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function show($id)
    {
        // Use find() with a check so a missing record gives a clear message
        $data = \App\Models\Peminjaman::find($id);

        if (!$data) {
            abort(404, 'Data peminjaman tidak ditemukan');
        }

        return view('peminjaman.show', compact('data'));
    }
}
