<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RakBuku extends Model
{
    protected $table = 'rak_buku';
    public $timestamps = false;

    protected $fillable = ['kode_rak', 'nama_rak', 'deskripsi_lokasi'];

    public function copies()
    {
        return $this->hasMany(EksemplarBuku::class, 'rak_id');
    }
}