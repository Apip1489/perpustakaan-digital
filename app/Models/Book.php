<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $table = 'books';

    protected $fillable = [
        'judul',
        'isbn',
        'tahun_terbit',
        'sinopsis',
        'cover_image',
        'publisher_id',
        'edisi',
        'jumlah_halaman',
        'bahasa',
        'stok_tersedia',
        'total_stok'
    ];

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'buku_penulis', 'id_buku', 'id_penulis');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'buku_kategori', 'id_buku', 'id_kategori');
    }

    public function copies()
    {
        return $this->hasMany(EksemplarBuku::class, 'buku_id');
    }

    public function ebooks()
    {
        return $this->hasMany(Ebook::class, 'id_buku');
    }

    /**
     * Sinkronisasi total_stok dan stok_tersedia dari tabel eksemplar_buku
     */
    public function syncStock(): void
    {
        $this->total_stok = $this->copies()->where('kondisi', '!=', 'hilang')->count();
        $this->stok_tersedia = $this->copies()
            ->where('status', 'tersedia')
            ->where('kondisi', 'bagus')
            ->count();
        $this->save();
    }
}
