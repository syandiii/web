<?php

namespace App\Http\Controllers;

class UserController extends \Illuminate\Routing\Controller
{
    public function index()
    {
        return view('user.dashboard');
    }

    public function riwayat()
    {
        return view('user.riwayat');
    }

    public function alat()
    {
        return view('user.alat');
    }

    public function transaksi()
    {
        return view('user.transaksi');
    }

    public function profil()
    {
        return view('user.profil');
    }
}