<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Kategori;
use App\Models\Musik;
use App\Models\Pelanggan;
use App\Models\Story;
use App\Models\Tema;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $tema = Tema::all();
        $musik = Musik::all();
        $kategori  = Kategori::all();

        return view('frontend.undangan', compact('tema', 'kategori'));
    }
    public function create($id)
    {
        $tema = Tema::findOrFail($id);
        $musik = Musik::all();
        $pelanggan = null; // kosong, karena create

        return view('frontend.undangan', compact('tema', 'musik', 'pelanggan'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_tema'         => 'required|exists:temas,id',
            'nama_suami'      => 'required|string|max:255',
            'ayah_suami'      => 'nullable|string|max:255',
            'ibu_suami'       => 'nullable|string|max:255',
            'nama_istri'      => 'required|string|max:255',
            'ayah_istri'      => 'nullable|string|max:255',
            'ibu_istri'       => 'nullable|string|max:255',
            'tempat_akad'     => 'nullable|string|max:255',
            'tanggal_akad'    => 'nullable|date',
            'waktu_akad'      => 'nullable',
            'tempat_resepsi'  => 'nullable|string|max:255',
            'tanggal_resepsi' => 'nullable|date',
            'waktu_resepsi'   => 'nullable',
            'maps_link'       => 'nullable|string',
            'foto_istri'      => 'nullable|image|mimes:jpg,jpeg,png|max:4048',
            'foto_suami'      => 'nullable|image|mimes:jpg,jpeg,png|max:4048',
            'foto_utama'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'id_musik'        => 'nullable|exists:musiks,id',
        ]);

        // handle foto istri
        if ($request->hasFile('foto_istri')) {
            $file = $request->file('foto_istri');
            $filename = time() . '_istri.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_istri'] = $filename;
        }

        // handle foto suami
        if ($request->hasFile('foto_suami')) {
            $file = $request->file('foto_suami');
            $filename = time() . '_suami.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_suami'] = $filename;
        }

        // handle foto utama
        if ($request->hasFile('foto_utama')) {
            $file = $request->file('foto_utama');
            $filename = time() . '_utama.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_utama'] = $filename;
        }

        // handle lagu
        if ($request->hasFile('lagu')) {
            $file = $request->file('lagu');
            $filename = time() . '_lagu.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/musik'), $filename);
            $data['lagu'] = $filename;
        }

        // simpan ke database
        $pelanggan = Pelanggan::create($data);

        // Simpan gallery
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('gallery', 'public');
                $pelanggan->galleries()->create([
                    'file' => $path,
                ]);
            }
        }

        // Simpan story
        if ($request->story) {
            foreach ($request->story as $story) {
                $pelanggan->stories()->create([
                    'tahun' => $story['tahun'] ?? null,
                    'judul' => $story['judul'] ?? null,
                    'deskripsi' => $story['deskripsi'] ?? null,
                ]);
            }
        }
        // dd($data);
        return redirect()->route('pelanggan.preview', $pelanggan->id);
    }

    // public function store(Request $request)
    // {
    //     try {
    //         $data = $request->validate([
    //             'id_tema'         => 'required|exists:temas,id',
    //             'nama_suami'      => 'required|string|max:255',
    //             'nama_istri'      => 'required|string|max:255',
    //             // sementara cukup minimal dulu
    //         ]);

    //         dd($data);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         dd($e->errors());
    //     }
    // }
    public function preview($id, Request $request)
    {
        $pelanggan = Pelanggan::with('tema')->findOrFail($id);
        $musik = Musik::all();

        if ($request->ajax()) {
            // return partial khusus untuk modal
            return view('frontend.tema.partials.preview_content', compact('pelanggan', 'musik'))->render();
        }

        // fallback kalau dibuka langsung lewat URL
        return view('frontend.tema.preview', compact('pelanggan', 'musik'));
    }




    public function show($id)
    {
        $pelanggan = Pelanggan::with('tema')->findOrFail($id);
        return view($pelanggan->tema->link, compact('pelanggan'));
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::with(['stories', 'galleries'])->findOrFail($id);
        $musik = Musik::all();
        $tema = Tema::findOrFail($pelanggan->id_tema);

        return view('frontend2.tema1.isi_data', compact('pelanggan', 'musik', 'tema'));
    }
    public function bayar($id)
    {
        $pelanggan = Pelanggan::with(['stories', 'galleries'])->findOrFail($id);
        $musik = Musik::all();
        $tema = Tema::findOrFail($pelanggan->id_tema);

        return view('frontend2.tema1.bayar', compact('pelanggan', 'musik', 'tema'));
    }




    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::with(['galleries', 'stories'])->findOrFail($id);

        $data = $request->validate([
            'id_tema'         => 'required|exists:temas,id',
            'nama_suami'      => 'required|string|max:255',
            'ayah_suami'      => 'nullable|string|max:255',
            'ibu_suami'       => 'nullable|string|max:255',
            'nama_istri'      => 'required|string|max:255',
            'ayah_istri'      => 'nullable|string|max:255',
            'ibu_istri'       => 'nullable|string|max:255',
            'tempat_akad'     => 'nullable|string|max:255',
            'tanggal_akad'    => 'nullable|date',
            'waktu_akad'      => 'nullable',
            'tempat_resepsi'  => 'nullable|string|max:255',
            'tanggal_resepsi' => 'nullable|date',
            'waktu_resepsi'   => 'nullable',
            'maps_link'       => 'nullable|string',
            'foto_istri'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_suami'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_utama'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'id_musik'        => 'nullable|exists:musiks,id',
        ]);

        // handle foto istri
        if ($request->hasFile('foto_istri')) {
            $file = $request->file('foto_istri');
            $filename = time() . '_istri.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_istri'] = $filename;
        }

        // handle foto suami
        if ($request->hasFile('foto_suami')) {
            $file = $request->file('foto_suami');
            $filename = time() . '_suami.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_suami'] = $filename;
        }

        // handle foto utama
        if ($request->hasFile('foto_utama')) {
            $file = $request->file('foto_utama');
            $filename = time() . '_utama.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/foto'), $filename);
            $data['foto_utama'] = $filename;
        }

        // update field biasa
        $pelanggan->update($data);

        // Gallery → tambahkan baru kalau ada upload
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('gallery', 'public');
                $pelanggan->galleries()->create([
                    'file' => $path,
                ]);
            }
        }

        // Story → bisa update atau replace, contoh: replace semua dulu
        if ($request->story) {
            // hapus story lama
            $pelanggan->stories()->delete();

            // simpan ulang
            foreach ($request->story as $story) {
                $pelanggan->stories()->create([
                    'tahun' => $story['tahun'] ?? null,
                    'judul' => $story['judul'] ?? null,
                    'deskripsi' => $story['deskripsi'] ?? null,
                ]);
            }
        }

        return redirect()->route('pelanggan.show', $pelanggan->id)
            ->with('success', 'Data undangan berhasil diperbarui.');
    }
}
