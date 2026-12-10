<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EksemplarBuku extends Model
{
    protected $table = 'eksemplar_buku';
    public $timestamps = false;

    protected $fillable = [
        'buku_id', 'rak_id', 'kode_barcode', 'kondisi', 'status'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'buku_id');
    }

    public function shelf()
    {
        return $this->belongsTo(RakBuku::class, 'rak_id');
    }
}