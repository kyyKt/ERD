<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'books';

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'kategori',
        'deskripsi',
        'cover',
        'stok',
        'bookshelf_id',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'stok'         => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    /**
     * Rak tempat buku ini disimpan.
     */
    public function bookshelf()
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id');
    }

    /**
     * Riwayat peminjaman buku ini.
     */
    public function peminjaman()
    {
        return $this->hasMany(Baru::class, 'book_id');
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }

    public function scopeByKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getCoverUrlAttribute(): string
    {
        return $this->cover
            ? asset('storage/' . $this->cover)
            : asset('images/no-cover.png');
    }

    public function getIsTersediaAttribute(): bool
    {
        return $this->stok > 0;
    }
}