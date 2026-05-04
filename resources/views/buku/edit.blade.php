@extends('layouts.master')

@section('header_title', 'Edit Buku: ' . $buku->judul_buku)
@section('header_subtitle', 'Anda sedang memperbarui detail untuk buku karya ' . $buku->penulis)

@section('content')
<div class="card">
    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
            </div>
            <div class="form-group">
                <label>Genre</label>
                <select name="genre_id" class="form-control" required>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ old('genre_id', $buku->genre_id) == $genre->id ? 'selected' : '' }}>{{ $genre->nama_genre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $buku->deskripsi) }}</textarea>
        </div>

        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Kolom Cover -->
            <div style="display: flex; flex-direction: column;">
                <label style="margin-bottom: 10px; display: block;">Cover Buku</label>
                <div style="height: 160px; display: flex; align-items: flex-start; margin-bottom: 10px;">
                    @if($buku->cover_buku)
                        <div style="text-align: left;">
                            <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="Current Cover" style="height: 130px; border: 1px solid #e2e8f0; object-fit: cover;">
                            <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 5px;">Cover saat ini</p>
                        </div>
                    @else
                        <div style="width: 100px; height: 130px; background: #f8fafc; border: 1px dashed #cbd5e1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8;">
                            <i class="fa-solid fa-image" style="font-size: 1.5rem; margin-bottom: 5px;"></i>
                            <span style="font-size: 0.65rem;">No Cover</span>
                        </div>
                    @endif
                </div>
                <input type="file" name="cover_buku" class="form-control" accept="image/*">
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Format: jpg, png, webp, max 10MB</p>
            </div>

            <!-- Kolom PDF -->
            <div style="display: flex; flex-direction: column;">
                <label style="margin-bottom: 10px; display: block;">File Buku (PDF)</label>
                <div style="height: 160px; display: flex; align-items: flex-start; margin-bottom: 10px;">
                    @if($buku->file_buku)
                        <div style="padding: 15px; background: #f0f9ff; border: 1px solid #bae6fd; display: inline-flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-file-pdf" style="font-size: 2rem; color: #0369a1;"></i>
                            <div>
                                <p style="font-size: 0.85rem; font-weight: 600; color: #0369a1; margin: 0;">PDF Tersedia</p>
                                <p style="font-size: 0.7rem; color: #0ea5e9; margin: 0;">File sudah terunggah</p>
                            </div>
                        </div>
                    @else
                        <div style="padding: 15px; background: #fff1f2; border: 1px dashed #fecaca; display: inline-flex; align-items: center; gap: 12px;">
                            <i class="fa-solid fa-file-circle-xmark" style="font-size: 2rem; color: #e11d48;"></i>
                            <div>
                                <p style="font-size: 0.85rem; font-weight: 600; color: #e11d48; margin: 0;">PDF Kosong</p>
                                <p style="font-size: 0.7rem; color: #fb7185; margin: 0;">Belum ada file</p>
                            </div>
                        </div>
                    @endif
                </div>
                <input type="file" name="file_buku" class="form-control" accept="application/pdf">
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Format: pdf, max 50MB</p>
            </div>
        </div>
        
        <div style="display: flex; gap: 10px; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Perbarui Buku</button>
            <a href="{{ route('buku.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
