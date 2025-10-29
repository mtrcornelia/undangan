<?php

namespace App\Http\Controllers;

use App\Models\Musik;
use App\Models\Tema;
use App\Models\Undangan;
use Illuminate\Http\Request;

class UndanganController extends Controller
{
    public function index()
    {
        return response()->json(Undangan::all());
    }

    public function create($id)
    {
        $tema = Tema::findOrFail($id); // ambil tema dari DB
        $musik = Musik::all();
        return view('frontend.tema1.isi_data', compact('tema', 'musik'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'link' => 'required|string',
        ]);

        $undangan = Undangan::create($data);
        return response()->json($undangan, 201);
    }

    public function show($id)
    {
        return Undangan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $undangan = Undangan::findOrFail($id);
        $undangan->update($request->all());
        return response()->json($undangan);
    }

    public function destroy($id)
    {
        Undangan::destroy($id);
        return response()->json(['message' => 'Undangan deleted']);
    }
}