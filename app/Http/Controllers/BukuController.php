<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar semua buku beserta genrenya.
     */
    public function index()
    {
        $bukus = Buku::with('genre')->get();
        return view('buku.index', compact('bukus'));
    }

    /**
     * Menampilkan form untuk menambah buku baru.
     */
    public function create()
    {
        $genres = Genre::all();
        return view('buku.create', compact('genres'));
    }

    /**
     * Menyimpan data buku baru ke database beserta file cover.
     */
    public function store(Request $request)
    {
        // Validasi input buku
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'deskripsi' => 'required|string',
            'genre_id' => 'required|exists:genres,id',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'file_buku' => 'nullable|mimes:pdf|max:51200',
        ]);

        $data = $request->all();
        $data['admin_id'] = Auth::id(); // Mengambil ID admin yang sedang login

        // Logika upload gambar cover jika ada file yang diunggah
        if ($request->hasFile('cover_buku')) {
            $path = $request->file('cover_buku')->store('covers', 'public');
            $data['cover_buku'] = $path;
        }

        // Logika upload file buku (PDF)
        if ($request->hasFile('file_buku')) {
            $path = $request->file('file_buku')->store('books', 'public');
            $data['file_buku'] = $path;
        }

        // Simpan data buku
        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit untuk buku tertentu.
     */
    public function edit(Buku $buku)
    {
        $genres = Genre::all();
        return view('buku.edit', compact('buku', 'genres'));
    }

    /**
     * Memperbarui data buku dan mengganti cover jika ada upload baru.
     */
    public function update(Request $request, Buku $buku)
    {
        // Validasi input update
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'deskripsi' => 'required|string',
            'genre_id' => 'required|exists:genres,id',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'file_buku' => 'nullable|mimes:pdf|max:51200',
        ]);

        $data = $request->all();

        // Logika update cover baru
        if ($request->hasFile('cover_buku')) {
            // Hapus file cover lama jika ada untuk menghemat penyimpanan
            if ($buku->cover_buku) {
                Storage::disk('public')->delete($buku->cover_buku);
            }
            // Simpan file cover baru
            $path = $request->file('cover_buku')->store('covers', 'public');
            $data['cover_buku'] = $path;
        }

        // Logika update file buku baru
        if ($request->hasFile('file_buku')) {
            if ($buku->file_buku) {
                Storage::disk('public')->delete($buku->file_buku);
            }
            $path = $request->file('file_buku')->store('books', 'public');
            $data['file_buku'] = $path;
        }

        // Update data di database
        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Menghapus buku dan file covernya.
     */
    public function destroy(Buku $buku)
    {
        // Hapus file fisik cover sebelum menghapus record database
        if ($buku->cover_buku) {
            Storage::disk('public')->delete($buku->cover_buku);
        }
        if ($buku->file_buku) {
            Storage::disk('public')->delete($buku->file_buku);
        }
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
