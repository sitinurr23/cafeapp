<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function index()
    {
        $makanans = Makanan::all();
        return view('makanans.index', compact('makanans'));
    }

    public function create()
    {
        return view('makanans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

       
        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
        }


        Makanan::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaFile,
        ]);

        return redirect()->route('makanans.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Makanan $makanan)
    {
        return view('makanans.edit', compact('makanan'));
    }

    public function update(Request $request, Makanan $makanan)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        if ($request->hasFile('gambar')) {

            if ($makanan->gambar && file_exists(public_path('images/' . $makanan->gambar))) {
                unlink(public_path('images/' . $makanan->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);

            $makanan->gambar = $namaFile;
        }

        $makanan->nama = $request->nama;
        $makanan->kategori = $request->kategori;
        $makanan->harga = $request->harga;
        $makanan->deskripsi = $request->deskripsi;
        $makanan->save();

        return redirect()->route('makanans.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Makanan $makanan)
    {

        if ($makanan->gambar && file_exists(public_path('images/' . $makanan->gambar))) {
            unlink(public_path('images/' . $makanan->gambar));
        }

        $makanan->delete();
        return redirect()->route('makanans.index')->with('success', 'Menu berhasil dihapus!');
    }
}
