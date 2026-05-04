<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard.
     * Mengambil data statistik seperti total buku dan genre untuk ditampilkan di kartu ringkasan.
     */
    public function index(Request $request)
    {
        $totalBuku = Buku::count(); // Menghitung total semua buku
        $totalGenre = Genre::count(); // Menghitung total semua genre
        
        // Memulai query buku dengan relasi genre
        $query = Buku::with('genre')->latest();

        // Fitur Pencarian (Judul atau Penulis)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_buku', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%');
            });
        }

        // Fitur Filter per Genre
        if ($request->filled('genre')) {
            $query->where('genre_id', $request->genre);
        }

        $bukus = $query->take(10)->get(); // Mengambil 10 buku sesuai kriteria
        $genres = Genre::all(); // Mengambil semua genre untuk dropdown filter

        // Mengirim data ke view dashboard.index
        return view('dashboard.index', compact('totalBuku', 'totalGenre', 'bukus', 'genres'));
    }

    /**
     * Menampilkan detail buku tertentu.
     */
    public function show(Buku $buku)
    {
        $buku->load('genre'); // Pastikan data genre ikut terambil
        return view('dashboard.show', compact('buku'));
    }
}
