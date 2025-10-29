<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tema;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $tema = Tema::Where('status', 'Aktif')->get();
        $kategori  = Kategori::all();

        return view('frontend.index', compact('tema', 'kategori'));
    }
    public function previewTema($slug)
    {
        $tema = Tema::where('slug', $slug)->firstOrFail();

        // kalau tiap tema punya file blade sendiri
        if (view()->exists("frontend.tema.$slug.preview")) {
            return view("frontend.tema.$slug.preview", compact('tema'));
        }

        // fallback kalau belum ada file khusus → pakai default
        return view("frontend.tema1.create_invitation", compact('tema'));
    }
}
