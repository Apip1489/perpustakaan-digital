<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BukuPenulis extends Pivot
{
    protected $table = 'buku_penulis';

    public $timestamps = false;

    protected $fillable = [
        'id_buku',
        'id_penulis',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'id_buku');
    }

    public function author()
    {
        return $this->belongsTo(Author::class, 'id_penulis');
    }
}