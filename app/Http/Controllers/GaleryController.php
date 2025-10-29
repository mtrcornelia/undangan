<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    public function index()
    {
        return response()->json(Galery::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_tema' => 'required|exists:tema,id',
            'id_undangan' => 'required|exists:undangan,id',
            'foto' => 'required|string',
        ]);

        $galery = Galery::create($data);
        return response()->json($galery, 201);
    }

    public function show($id)
    {
        return Galery::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $galery = Galery::findOrFail($id);
        $galery->update($request->all());
        return response()->json($galery);
    }

    public function destroy($id)
    {
        $gallery = Galery::findOrFail($id);

        // Hapus file fisik
        if ($gallery->file && \Storage::disk('public')->exists($gallery->file)) {
            \Storage::disk('public')->delete($gallery->file);
        }

        // Hapus data dari database
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }
}