<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    use HasFactory;

    protected $table = 'tour_guides';

    protected $fillable = [
        'nama_lengkap',
        'slug',
        'asal_operator',
        'telepon',
        'keahlian',
        'gambar_muka',
        'is_active',
        'created_by',
    ];

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
