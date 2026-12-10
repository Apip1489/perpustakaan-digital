<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    const UPDATED_AT = null;

    protected $fillable = ['nama_kategori'];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'buku_kategori', 'id_kategori', 'id_buku');
    }
}
