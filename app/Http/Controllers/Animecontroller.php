<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class AnimeController extends Controller
{
    // READ - Tampilkan semua anime
    public function index()
    {
        $anime = Anime::orderBy('rating', 'desc')->get();
        return view('anime.index', compact('anime'));
    }

    // CREATE - Tampilkan form tambah
    public function create()
    {
        return view('anime.create');
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:150',
            'genre'   => 'required|string|max:100',
            'type'    => 'nullable|in:TV Series,Movie,OVA,ONA,Special',
            'studio'  => 'nullable|string|max:100',
            'rating'  => 'nullable|numeric|min:0|max:10',
            'status'  => 'nullable|in:Watching,Completed,Plan to Watch,Dropped',
            'episode' => 'nullable|integer|min:0',
        ]);

        Anime::create($request->all());

        return redirect()->route('anime.index')
                         ->with('success', "Anime \"{$request->judul}\" berhasil ditambahkan!");
    }

    // UPDATE - Tampilkan form edit
    public function edit(Anime $anime)
    {
        return view('anime.edit', compact('anime'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, Anime $anime)
    {
        $request->validate([
            'judul'   => 'required|string|max:150',
            'genre'   => 'required|string|max:100',
            'type'    => 'nullable|in:TV Series,Movie,OVA,ONA,Special',
            'studio'  => 'nullable|string|max:100',
            'rating'  => 'nullable|numeric|min:0|max:10',
            'status'  => 'nullable|in:Watching,Completed,Plan to Watch,Dropped',
            'episode' => 'nullable|integer|min:0',
        ]);

        $anime->update($request->all());

        return redirect()->route('anime.index')
                         ->with('success', "Anime \"{$anime->judul}\" berhasil diperbarui!");
    }

    // DELETE - Hapus data
    public function destroy(Anime $anime)
    {
        $judul = $anime->judul;
        $anime->delete();

        return redirect()->route('anime.index')
                         ->with('success', "Anime \"{$judul}\" berhasil dihapus.");
    }
}