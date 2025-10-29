<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tema;
use Illuminate\Http\Request;

class TemaController extends Controller
{
    public function index()
    {
        $tema = Tema::all();
        $kategori  = Kategori::all();

        return view('backend.tema.index', compact('tema', 'kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tema' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'link' => 'nullable|url',
            'deskripsi' => 'nullable|string',
            'id_kategori' => 'required|integer',
            'status' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan dulu data tanpa gambar
        $tema = Tema::create([
            'nama_tema' => $validated['nama_tema'],
            'harga' => $validated['harga'],
            'link' => $validated['link'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'id_kategori' => $validated['id_kategori'],
            'status' => $validated['status'],
            'gambar' => null, // nanti diupdate
        ]);

        // Kalau ada file gambar, simpan dengan nama khusus
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ext = $file->getClientOriginalExtension();
            $fileName = "tema-{$tema->id}." . $ext;
            $path = $file->storeAs('images/tema', $fileName, 'public');

            // update data tema dengan path gambar
            $tema->update(['gambar' => $path]);
        }

        return redirect()->route('admin.tema.index')->with('success', 'Tema berhasil ditambahkan!');
    }



    public function show($id)
    {
        return Tema::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $tema = Tema::findOrFail($id);
        $tema->update($request->all());
        return redirect()->route('admin.tema.index')->with('success', 'Tema berhasil diedit!');
    }

    public function destroy($id)
    {
        Tema::destroy($id);
        return redirect()->route('admin.tema.index')->with('success', 'Tema berhasil dihapus!');
    }
}
