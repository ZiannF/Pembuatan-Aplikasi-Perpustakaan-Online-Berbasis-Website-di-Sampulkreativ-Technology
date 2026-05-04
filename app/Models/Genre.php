<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genre extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi secara mass-assignment
    protected $fillable = [
        'nama_genre'
    ];

    /**
     * Relasi HasMany: Satu genre memiliki banyak buku
     * Menghubungkan model Genre dengan model Buku
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
