<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    const UPDATED_AT = null;

    protected $fillable = [
        'peminjaman_id', 'eksemplar_id', 'status'
    ];

    public function loan()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function copy()
    {
        return $this->belongsTo(EksemplarBuku::class, 'eksemplar_id');
    }

    public function returnDetail()
    {
        return $this->hasOne(DetailPengembalian::class, 'id_detailpeminjaman');
    }
}