@extends('layouts.master')

@section('header_title', 'Dashboard')
@section('header_subtitle', 'Statistik perpustakaan saat ini')

@section('content')
<!-- Bagian Kartu Statistik -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-book"></i>
        </div>
        <div class="stat-info">
            <h3>Total Buku</h3>
            <p>{{ $totalBuku }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3>Total Genre</h3>
            <p>{{ $totalGenre }}</p>
        </div>
    </div>
</div>

<!-- Bagian Daftar Buku Terbaru -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h3 style="font-size: 1.1rem; font-weight: 600;">Buku Terbaru</h3>
        
        <!-- Form Pencarian dan Filter dengan Custom Dropdown -->
        <div style="display: flex; gap: 10px; flex: 1; max-width: 650px; align-items: center;">
            <form action="{{ route('dashboard') }}" method="GET" style="display: flex; gap: 10px; flex: 1;">
                <div class="search-container" style="flex: 1;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Cari judul..." value="{{ request('search') }}">
                </div>
                
                <!-- Custom Modern Dropdown -->
                <div style="position: relative; min-width: 170px;" id="genre-filter-container">
                    <div id="genre-trigger" style="display: flex; justify-content: space-between; align-items: center; background-color: white; border: 2px solid var(--border-color); font-weight: 600; border-radius: 12px; height: 100%; padding: 0 1rem; cursor: pointer; transition: all 0.3s ease; min-height: 45px;">
                        <span id="selected-text" style="font-size: 0.9rem;">{{ request('genre') ? $genres->firstWhere('id', request('genre'))->nama_genre : 'Semua Kategori' }}</span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; color: var(--text-muted);"></i>
                    </div>
                    
                    <div id="genre-options" style="display: none; position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: white; border-radius: 16px; box-shadow: var(--shadow-premium); z-index: 1001; padding: 6px; border: 1px solid var(--border-color); overflow: hidden;">
                        <div class="genre-option" data-value="" style="padding: 8px 12px; border-radius: 10px; cursor: pointer; font-size: 0.85rem; font-weight: 500; color: var(--text-main); transition: all 0.2s;">
                            Semua Kategori
                        </div>
                        @foreach($genres as $genre)
                            <div class="genre-option" data-value="{{ $genre->id }}" style="padding: 8px 12px; border-radius: 10px; cursor: pointer; font-size: 0.85rem; font-weight: 500; color: var(--text-main); transition: all 0.2s;">
                                {{ $genre->nama_genre }}
                            </div>
                        @endforeach
                    </div>
                    
                    <input type="hidden" name="genre" id="hidden-genre" value="{{ request('genre') }}">
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 0 1.5rem;">Cari</button>
                
                @if(request()->anyFilled(['search', 'genre']))
                    <a href="{{ route('dashboard') }}" class="btn btn-outline" style="padding: 0 1rem; display: flex; align-items: center;" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </form>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const trigger = document.getElementById('genre-trigger');
                const optionsList = document.getElementById('genre-options');
                const optionItems = document.querySelectorAll('.genre-option');
                const hiddenInput = document.getElementById('hidden-genre');
                const form = trigger.closest('form');

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = optionsList.style.display === 'block';
                    optionsList.style.display = isOpen ? 'none' : 'block';
                    trigger.style.borderColor = isOpen ? 'var(--border-color)' : 'var(--primary-color)';
                });

                optionItems.forEach(item => {
                    item.addEventListener('click', () => {
                        hiddenInput.value = item.getAttribute('data-value');
                        form.submit();
                    });

                    item.addEventListener('mouseenter', () => {
                        item.style.backgroundColor = 'var(--accent-color)';
                        item.style.color = 'var(--primary-color)';
                    });

                    item.addEventListener('mouseleave', () => {
                        item.style.backgroundColor = 'transparent';
                        item.style.color = 'var(--text-main)';
                    });
                });

                document.addEventListener('click', () => {
                    optionsList.style.display = 'none';
                    trigger.style.borderColor = 'var(--border-color)';
                });
            });
        </script>
    </div>

    <!-- Grid Buku menggunakan layout kartu -->
    <div class="book-grid">
        @forelse($bukus as $buku)
        <a href="{{ route('dashboard.buku.show', $buku->id) }}" class="book-card" style="text-decoration: none; color: inherit;">
            <img src="{{ $buku->cover_buku ? asset('storage/' . $buku->cover_buku) : 'https://placehold.co/300x400?text=' . urlencode($buku->judul_buku) }}" alt="{{ $buku->judul_buku }}" class="book-card-img">
            <h3>{{ $buku->judul_buku }}</h3>
            <p>{{ $buku->penulis }}</p>
            <div class="tag-row" style="margin-top: auto;">
                <span class="badge">{{ $buku->genre->nama_genre }}</span>
                <span class="badge">{{ $buku->tahun_terbit }}</span>
            </div>
        </a>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">
            <i class="fa-solid fa-book-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p>Buku tidak ditemukan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
