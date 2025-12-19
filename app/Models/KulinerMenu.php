<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KulinerMenu extends Model
{
    use HasFactory;

    protected $table = 'kuliner_menu'; // Nama tabel yang benar

    protected $fillable = [
        'kuliner_id',
        'kategori_menu',
        'nama_menu',
        'deskripsi_menu',
        'gambar_menu'
    ];

    public function kuliner()
    {
        return $this->belongsTo(Kuliner::class);
    }
}
