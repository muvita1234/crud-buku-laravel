<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahkan ini jika menggunakan factory
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database (Opsional jika nama tabelnya 'bukus')
     */
    protected $table = 'bukus';

    /**
     * Disarankan menggunakan $fillable daripada $guarded kosong untuk keamanan (Mass Assignment).
     * Pastikan kolom-kolom ini sesuai dengan nama kolom di database kamu.
     */
    protected $fillable = [
        'judul',
        'pengarang',
        'tahun_terbit',
        'penerbit_id',
        'kategori_id',
    ];

    /**
     * Relasi ke model Kategori
     * Buku dimiliki oleh (belongsTo) Kategori
     */
    public function kategori(): BelongsTo
    {
        // Parameter kedua adalah foreign key di tabel 'bukus'
        // Parameter ketiga adalah primary key di tabel 'kategoris' (biasanya 'id')
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    /**
     * Relasi ke model Penerbit
     * Buku dimiliki oleh (belongsTo) Penerbit
     */
    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(Penerbit::class, 'penerbit_id', 'id');
    }
}