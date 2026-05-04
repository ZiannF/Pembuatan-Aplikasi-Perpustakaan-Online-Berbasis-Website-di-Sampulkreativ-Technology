<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Membuat tabel genres untuk kategori buku
        Schema::create('genres', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('nama_genre'); // Nama kategori (Fiksi, Sejarah, dll)
            $table->timestamps(); // create_at dan update_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('genres');
    }
};
