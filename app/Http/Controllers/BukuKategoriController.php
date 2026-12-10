<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BukuKategori extends Pivot
{
    protected $table = 'buku_kategori';

    public $timestamps = false;

    protected $fillable = [
        'id_buku',
        'id_kategori',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'id_buku');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_kategori');
    }
}