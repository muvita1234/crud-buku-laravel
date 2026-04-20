<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// PERBAIKAN: Tambahkan '\Relations\' agar tipe data HasMany dikenali dengan benar
use Illuminate\Database\Eloquent\Relations\HasMany; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penerbit extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penerbits';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_penerbit'
    ];

    /**
     * Relasi ke model Buku
     * Satu penerbit bisa memiliki banyak buku
     */
    public function bukus(): HasMany
    {
        // Parameter kedua 'penerbit_id' memastikan Laravel mencari foreign key yang tepat di tabel bukus
        return $this->hasMany(Buku::class, 'penerbit_id');
    }
}