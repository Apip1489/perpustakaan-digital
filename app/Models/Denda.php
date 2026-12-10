<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';
    public $timestamps = false;

    protected $fillable = [
        'id_detail_pengembalian', 'jenis_denda', 'jumlah_denda',
        'jumlah_dibayar', 'status_pembayaran', 'tgl_pembayaran', 'keterangan'
    ];

    protected function casts(): array
    {
        return [
            'tgl_pembayaran' => 'datetime',
        ];
    }

    public function returnDetail()
    {
        return $this->belongsTo(DetailPengembalian::class, 'id_detail_pengembalian');
    }
}