<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi ke model Buku
     * Penting: Fungsi ini digunakan di Controller untuk cek data sebelum hapus
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }

    /**
     * Accessor: Membuat tampilan nama kategori rapi (Capitalize)
     */
    public function getNamaKategoriAttribute($value)
    {
        return ucwords(strtolower($value));
    }
}