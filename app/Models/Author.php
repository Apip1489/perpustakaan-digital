<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use SoftDeletes;

    protected $table = 'authors';
    const UPDATED_AT = null; // Tabel hanya memiliki created_at & deleted_at

    protected $fillable = [
        'nama_penulis',
        'biografi',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'buku_penulis', 'id_penulis', 'id_buku');
    }
}
