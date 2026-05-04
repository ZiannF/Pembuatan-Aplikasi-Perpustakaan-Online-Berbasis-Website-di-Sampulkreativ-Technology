<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Menampilkan daftar semua genre.
     */
    public function index()
    {
        $genres = Genre::all();
        return view('genre.index', compact('genres'));
    }

    /**
     * Menampilkan form untuk menambah genre baru (Hanya Admin).
     */
    public function create()
    {
        return view('genre.create');
    }

    /**
     * Menyimpan data genre baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_genre' => 'required|string|max:255|unique:genres,nama_genre',
        ], [
            'nama_genre.unique' => 'Nama genre sudah ada',
        ]);

        // Simpan ke database menggunakan Mass Assignment
        Genre::create($request->all());

        return redirect()->route('genre.index')->with('success', 'Genre berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit untuk genre tertentu.
     */
    public function edit(Genre $genre)
    {
        return view('genre.edit', compact('genre'));
    }

    /**
     * Memperbarui data genre di database.
     */
    public function update(Request $request, Genre $genre)
    {
        $request->validate([
            'nama_genre' => 'required|string|max:255|unique:genres,nama_genre,' . $genre->id,
        ], [
            'nama_genre.unique' => 'Nama genre sudah ada',
        ]);

        // Update data genre
        $genre->update($request->all());

        return redirect()->route('genre.index')->with('success', 'Genre berhasil diperbarui.');
    }

    /**
     * Menghapus data genre dari database.
     */
    public function destroy(Genre $genre)
    {
        $genre->delete();
        return redirect()->route('genre.index')->with('success', 'Genre berhasil dihapus.');
    }
}
