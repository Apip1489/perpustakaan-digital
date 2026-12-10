<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengembalian extends Model
{
    protected $table = 'detail_pengembalian';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_pengembalian', 'id_detailpeminjaman',
        'status_penyelesaian', 'catatan_kondisi'
    ];

    public function returnHeader()
    {
        return $this->belongsTo(Pengembalian::class, 'id_pengembalian');
    }

    public function loanDetail()
    {
        return $this->belongsTo(DetailPeminjaman::class, 'id_detailpeminjaman');
    }

    public function fines()
    {
        return $this->hasMany(Denda::class, 'id_detail_pengembalian');
    }
}