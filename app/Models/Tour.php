<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'address',
        'maps_link',
        'phone',
        'price',
        'capacity',
        'duration',
        'facilities',
        'main_image',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke TourRoute
     */
    public function routes()
    {
        return $this->hasMany(TourRoute::class)->ordered();
    }

    /**
     * Relasi ke User (pembuat)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi polymorphic untuk main image (seperti Event, Kuliner, Kerajinan)
     */
    public function mainImage()
    {
        return $this->morphOne(Image::class, 'imageable')->where('is_main', true);
    }

    /**
     * Relasi polymorphic untuk semua images
     */
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('order');
    }

    /**
     * Accessor untuk main image URL (fallback ke kolom main_image)
     */
    public function getMainImageUrlAttribute()
    {
        // Prioritaskan relasi mainImage
        if ($this->relationLoaded('mainImage') && $this->mainImage) {
            return $this->mainImage->url;
        }

        // Fallback ke kolom main_image
        if ($this->main_image) {
            return asset('storage/' . $this->main_image);
        }

        return asset('images/placeholder.jpg');
    }

    /**
     * Gunakan kolom slug untuk route model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
