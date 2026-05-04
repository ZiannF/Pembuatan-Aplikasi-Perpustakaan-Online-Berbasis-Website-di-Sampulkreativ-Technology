@extends('layouts.master')

@section('header_title', 'Detail Buku')
@section('header_subtitle', $buku->judul_buku)

@section('content')
<div class="card" style="padding: 2.5rem;">
    <div style="display: flex; gap: 3rem; flex-wrap: wrap;">
        <!-- Area Cover -->
        <div style="flex: 0 0 300px;">
            <img src="{{ $buku->cover_buku ? asset('storage/' . $buku->cover_buku) : 'https://placehold.co/300x400?text=' . urlencode($buku->judul_buku) }}" 
                 alt="{{ $buku->judul_buku }}" 
                 style="width: 100%; aspect-ratio: 3/4; object-fit: cover; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        </div>

        <!-- Area Informasi -->
        <div style="flex: 1; min-width: 300px;">
            <div style="margin-bottom: 2rem;">
                <span class="badge" style="background: var(--primary-color); color: white; padding: 6px 12px; font-size: 0.8rem; margin-bottom: 1rem;">
                    {{ $buku->genre->nama_genre }}
                </span>
                <h1 style="font-size: 2.25rem; font-weight: 800; margin: 0.5rem 0; color: var(--text-main); text-transform: capitalize;">
                    {{ $buku->judul_buku }}
                </h1>
                <p style="font-size: 1.25rem; color: var(--text-muted); font-weight: 500;">
                    oleh <span style="color: var(--text-main);">{{ $buku->penulis }}</span>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; padding: 1.5rem; background: #f8fafc; border: 1px solid var(--border-color);">
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Tahun Terbit</p>
                    <p style="font-size: 1.1rem; font-weight: 600;">{{ $buku->tahun_terbit }}</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Kategori</p>
                    <p style="font-size: 1.1rem; font-weight: 600;">{{ $buku->genre->nama_genre }}</p>
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; color: var(--primary-color); position: relative; padding-bottom: 8px;">
                    Deskripsi Buku
                    <span style="position: absolute; bottom: 0; left: 0; width: 40px; height: 3px; background: var(--primary-color);"></span>
                </h3>
                <p style="line-height: 1.8; color: var(--text-main); font-size: 1.05rem; white-space: pre-line;">
                    {{ $buku->deskripsi }}
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                @if($buku->file_buku)
                    <a href="{{ asset('storage/' . $buku->file_buku) }}" target="_blank" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1rem; gap: 12px; background: #0f172a;">
                        <i class="fa-solid fa-book-open-reader" style="font-size: 1.2rem;"></i> Baca Sekarang
                    </a>
                @else
                    <button class="btn btn-outline" disabled style="padding: 1rem 2.5rem; font-size: 1rem; gap: 12px; opacity: 0.6; border-style: dashed;">
                        <i class="fa-solid fa-file-circle-xmark"></i> PDF Belum Tersedia
                    </button>
                @endif
                
                <a href="{{ route('dashboard') }}" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1rem;">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
