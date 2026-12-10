<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    const UPDATED_AT = null; // Hapus baris ini jika tabel members juga punya kolom updated_at

    protected $fillable = [
        'user_id',
        'nomor_kartu_anggota',
        'limit_pinjam_buku',
        'jenis_kelamin',
        'alamt',
        'no_telepon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}