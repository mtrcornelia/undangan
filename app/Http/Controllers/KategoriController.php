<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori  = Kategori::all();

        return view('backend.kategori.index', compact('kategori', 'kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori' => 'nullable|string',
        ]);

        $kategori = Kategori::create($data);
        return redirect()->route('admin.kategori.index')->with('success', 'kategori berhasil ditambahkan!');
    }

    public function show($id)
    {
        return Kategori::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        return redirect()->route('admin.kategori.index')->with('success', 'kategori berhasil diubah!');
    }

    public function destroy($id)
    {
        Kategori::destroy($id);
        return redirect()->route('admin.kategori.index')->with('success', 'kategori berhasil dihapus!');
    }
}
