<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function create($id)
    {
        $pelanggan = Pelanggan::findOrFail($id); // kosong, karena create

        return view('frontend.tema1.bayar', compact('pelanggan'));
    }
}
