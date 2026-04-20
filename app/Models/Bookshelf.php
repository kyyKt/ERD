<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    use HasFactory;

    protected $table = 'bookshelf';

    protected $fillable = [
        'nama_rak',
        'kode_rak',
        'lokasi',
        'deskripsi',
        'kapasitas',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    /**
     * Buku-buku yang berada di rak ini.
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'bookshelf_id');
    }

    // ── Accessors ─────────────────────────────────────────────

    /**
     * Jumlah buku yang saat ini ada di rak.
     */
    public function getJumlahBukuAttribute(): int
    {
        return $this->books()->count();
    }

    /**
     * Sisa kapasitas rak.
     */
    public function getSisaKapasitasAttribute(): int
    {
        return max(0, $this->kapasitas - $this->jumlah_buku);
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopeByKode($query, string $kode)
    {
        return $query->where('kode_rak', $kode);
    }
}