<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kerajinan extends Model
{
    use HasFactory;

    protected $table = 'kerajinan'; // Tambahkan ini untuk specify nama tabel

    protected $fillable = [
        'title',
        'slug',
        'description',
        'material',
        'price',
        'phone',
        'location',
        'main_image',
        'is_active',
        'created_by',
    ];

    public function images()
    {
        return $this->hasMany(Image::class); // Sesuaikan dengan model image
    }

    public function mainImage()
    {
        return $this->hasOne(Image::class)->where('is_main', true); // Sesuaikan
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
