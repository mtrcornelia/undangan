<?php

namespace App\Http\Controllers;

use App\Models\Musik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MusikController extends Controller
{
    public function index()
    {
        $musik  = Musik::all();

        return view('backend.musik.index', compact('musik', 'musik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penyanyi' => 'required|string|max:255',
            'file' => 'nullable|mimes:mp3,wav,ogg|max:20480', // 10MB
        ]);

        $musik = new Musik();
        $musik->judul = $request->judul;
        $musik->penyanyi = $request->penyanyi;

        if ($request->hasFile('file')) {
            // bikin nama file unik
            $filename = time() . '.' . $request->file('file')->getClientOriginalExtension();

            // pindahkan ke folder public/musik
            $request->file('file')->move(public_path('musik'), $filename);

            // simpan nama file ke database
            $musik->file = $filename;
        }
        // print_r($musik);
        // echo $musik->file;
        $musik->save();

        return redirect()->route('admin.musik.index')->with('success', 'Musik berhasil ditambahkan!');
    }



    public function update(Request $request, Musik $musik)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penyanyi' => 'required|string|max:255',
            'file' => 'nullable|mimes:mp3,wav,ogg|max:10240',
        ]);

        $data = $request->all();

        if ($request->hasFile('file')) {
            // hapus file lama kalau ada
            if ($musik->file && Storage::disk('public')->exists($musik->file)) {
                Storage::disk('public')->delete($musik->file);
            }
            $data['file'] = $request->file('file')->store('musik', 'public');
        }

        // $musik->update($data);
        // return redirect()->route('admin.musik.index')->with('success', 'Musik berhasil diperbarui!');
    }

    public function destroy(Musik $musik)
    {
        if ($musik->file && Storage::disk('public')->exists($musik->file)) {
            Storage::disk('public')->delete($musik->file);
        }
        $musik->delete();
        return redirect()->route('admin.musik.index')->with('success', 'Musik berhasil dihapus!');
    }
}
