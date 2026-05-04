@extends('layouts.master')

@section('header_title', 'Tambah Genre')
@section('header_subtitle', 'Masukkan detail genre baru')

@section('content')
    <div style="display: flex; justify-content: center; padding-top: 2rem;">
        <div class="card"
            style="width: 100%; max-width: 700px; padding: 3.5rem; border: none; box-shadow: var(--shadow-premium);">
            <form action="{{ route('genre.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label
                        style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; font-weight: 700;">Nama
                        Kategori Baru</label>
                    <input type="text" name="nama_genre" class="form-control" placeholder="Contoh: Sejarah, Horror, Novel"
                        style="padding: 1.25rem; font-size: 1.1rem; border-radius: 16px; border: 2px solid var(--border-color); font-weight: 600;"
                        required autofocus>
                </div>

                <div style="display: flex; gap: 15px;">
                    <button type="submit" class="btn btn-primary"
                        style="padding: 1rem 3rem; font-size: 1rem; border-radius: 50px;">
                        <i></i> Simpan Genre
                    </button>
                    <a href="{{ route('genre.index') }}" class="btn btn-outline"
                        style="padding: 1rem 2.5rem; font-size: 1rem; border-radius: 50px;">
                        Batalkan
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection