<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    const UPDATED_AT = null;

    protected $fillable = [
        'kode_pengembalian', 'id_petugas', 'id_peminjaman', 'waktu_pengembalian'
    ];

    protected function casts(): array
    {
        return [
            'waktu_pengembalian' => 'datetime',
        ];
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }

    public function loan()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }

    public function details()
    {
        return $this->hasMany(DetailPengembalian::class, 'id_pengembalian');
    }
}