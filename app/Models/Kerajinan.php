<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kerajinan extends Model
{
    use HasFactory;

    protected $table = 'kerajinan';

    protected $fillable = [
        'title','slug','description','address','phone',
        'material','price','maps_link','terms','facilities',
        'main_image','created_by',
    ];

    protected $appends = ['image_url'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('order');
    }
    public function mainImage()
    {
        return $this->morphOne(Image::class, 'imageable')->where('is_primary', true);
    }

    public function getImageUrlAttribute()
    {
        return $this->main_image ? asset('storage/'.$this->main_image) : asset('images/placeholder.jpg');
    }
}
