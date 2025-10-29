<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index()
    {
        return response()->json(Tamu::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_tema' => 'required|exists:tema,id',
            'id_pengantin' => 'nullable|string',
            'nama_tamu' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        $tamu = Tamu::create($data);
        return response()->json($tamu, 201);
    }

    public function show($id)
    {
        return Tamu::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $tamu = Tamu::findOrFail($id);
        $tamu->update($request->all());
        return response()->json($tamu);
    }

    public function destroy($id)
    {
        Tamu::destroy($id);
        return response()->json(['message' => 'Tamu deleted']);
    }
}