@extends('layouts.master')

@section('header_title', 'Kelola Data Genre')
@section('header_subtitle', 'Total ' . $genres->count() . ' genre tersedia')

@section('content')
{{-- Tombol tambah genre hanya muncul jika sudah login (Admin) --}}
@auth
<div style="margin-bottom: 2rem;">
    <a href="{{ route('genre.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Genre
    </a>
</div>
@endauth

<!-- Grid tampilan genre dalam bentuk kartu kecil -->
<div class="genre-grid">
    @foreach($genres as $genre)
    <div class="genre-card">
        <i class="fa-solid fa-tag" style="color: var(--text-muted);"></i>
        <div style="flex: 1;">
            <span style="font-weight: 500;">{{ $genre->nama_genre }}</span>
        </div>
        
        {{-- Tombol aksi Edit/Hapus hanya muncul untuk Admin --}}
        @auth
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('genre.edit', $genre->id) }}" style="color: var(--text-muted);"><i class="fa-solid fa-pen-to-square"></i></a>
            <form action="{{ route('genre.destroy', $genre->id) }}" method="POST" onsubmit="confirmDelete(event, this, 'Menghapus genre ini juga akan menghapus semua buku yang berada dalam genre ini!')">
                @csrf
                @method('DELETE')
                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
        @endauth
    </div>
    @endforeach
</div>
@endsection
