<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends \Illuminate\Routing\Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
}