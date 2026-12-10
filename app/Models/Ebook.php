<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    protected $table = 'ebooks';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_buku', 'file_path', 'format_file', 'ukuran_file'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'id_buku');
    }
}