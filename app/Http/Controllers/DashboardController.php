<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Musik;
use App\Models\Pelanggan;
use App\Models\Tema;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $tema = Tema::all();
        $kategori  = Kategori::all();
        $musik  = Musik::all();
        $pelanggan  = Pelanggan::all();
        $user  = User::all();
        if (auth()->user()->level === 'user') {
            // jika login sebagai user biasa
            return view('backend.view.beranda', compact('tema', 'kategori', 'musik', 'pelanggan', 'user'));
        }

        // default admin / level lain
        return view('backend.index', compact('tema', 'kategori', 'musik', 'pelanggan', 'user'));
    }
}
