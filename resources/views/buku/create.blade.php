@extends('layouts.master')

@section('header_title', 'Tambah Buku')
@section('header_subtitle', 'Masukkan detail buku baru ke koleksi')

@section('content')
<div class="card">
    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan judul buku" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun (contoh: 2023)" required>
            </div>
            <div class="form-group">
                <label>Genre</label>
                <select name="genre_id" class="form-control" required>
                    <option value="" disabled selected>Pilih Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}">{{ $genre->nama_genre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tulis sinopsis atau deskripsi buku..."></textarea>
        </div>

        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div style="display: flex; flex-direction: column;">
                <label style="margin-bottom: 10px; display: block;">Cover Buku</label>
                <div style="height: 100px; background: #f8fafc; border: 1px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; color: #94a3b8; margin-bottom: 10px;">
                    <i class="fa-solid fa-image" style="font-size: 1.5rem; margin-right: 10px;"></i>
                    <span style="font-size: 0.8rem;">Pilih gambar cover...</span>
                </div>
                <input type="file" name="cover_buku" class="form-control" accept="image/*">
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Format: jpg, png, webp, max 10MB</p>
            </div>
            <div style="display: flex; flex-direction: column;">
                <label style="margin-bottom: 10px; display: block;">File Buku (PDF)</label>
                <div style="height: 100px; background: #f8fafc; border: 1px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; color: #94a3b8; margin-bottom: 10px;">
                    <i class="fa-solid fa-file-pdf" style="font-size: 1.5rem; margin-right: 10px;"></i>
                    <span style="font-size: 0.8rem;">Pilih file PDF...</span>
                </div>
                <input type="file" name="file_buku" class="form-control" accept="application/pdf">
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Format: pdf, max 50MB</p>
            </div>
        </div>
        
        <div style="display: flex; gap: 10px; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Simpan Buku</button>
            <a href="{{ route('buku.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
