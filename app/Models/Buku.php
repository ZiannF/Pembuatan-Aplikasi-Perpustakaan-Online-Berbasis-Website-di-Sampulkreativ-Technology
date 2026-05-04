<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi melalui form (Mass Assignment)
    protected $fillable = [
        'judul_buku',
        'penulis',
        'tahun_terbit',
        'deskripsi',
        'cover_buku',
        'file_buku',
        'genre_id',
        'admin_id'
    ];

    /**
     * Relasi BelongsTo: Satu buku dimiliki oleh satu genre
     * Menghubungkan model Buku kembali ke Genre menggunakan genre_id
     */
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * Relasi BelongsTo: Satu buku diinput/dikelola oleh satu admin
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
