@extends('layouts.master')

@section('header_title', 'Kelola Data Buku')
@section('header_subtitle', 'Total ' . $bukus->count() . ' buku tersedia')

@section('content')
<!-- Filter dan Search Bar -->
<div class="card" style="margin-bottom: 2rem; padding: 1rem 1.5rem;">
    <div style="display: flex; gap: 15px; align-items: center;">
        <div class="search-container">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari judul buku atau penulis...">
        </div>
        <div style="border: 1px solid var(--border-color); padding: 0.625rem 1rem; border-radius: 10px; display: flex; align-items: center; gap: 8px; font-size: 0.875rem; color: var(--text-muted); cursor: pointer;">
            <i class="fa-solid fa-tags"></i>
            <span>Semua Genre</span>
            <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i>
        </div>
    </div>
</div>

<!-- Tabel Utama Kelola Data Buku -->
<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
        <h3 style="font-size: 1.1rem; font-weight: 600;">Daftar Koleksi Buku</h3>
        
        {{-- Tombol Tambah Buku hanya untuk Admin --}}
        @auth
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Buku
        </a>
        @endauth
    </div>

    <!-- Container Tabel agar responsif -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Buku</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Genre</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $buku)
                <tr>
                    <td>#{{ str_pad($buku->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <img src="{{ $buku->cover_buku ? asset('storage/' . $buku->cover_buku) : 'https://placehold.co/100x150?text=No+Cover' }}" alt="" class="book-img">
                    </td>
                    <td style="font-weight: 600;">{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>
                        <span class="badge">{{ $buku->genre->nama_genre }}</span>
                    </td>
                    <td>
                        {{-- Tombol Edit/Hapus hanya muncul jika sudah login --}}
                        @auth
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-outline" style="padding: 4px 8px;"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="confirmDelete(event, this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 4px 8px; border: none;"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                        @else
                        <!-- Status jika user hanya Pembaca (tidak login) -->
                        <span style="font-size: 0.8rem; color: var(--text-muted);">Hanya Lihat</span>
                        @endauth
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
