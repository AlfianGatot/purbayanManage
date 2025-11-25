<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kuliner extends Model
{
    use HasFactory;

    protected $table = 'kuliner'; // Nama tabel yang benar

    protected $fillable = [
        'nama_restoran',
        'slug',
        'alamat',
        'link_maps',
        'telepon',
        'range_harga',
        'fasilitas',
        'deskripsi_restoran',
        'gambar_restoran'
    ];

    // Relasi ke KulinerMenu
    public function menus()
    {
        return $this->hasMany(KulinerMenu::class);
    }

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($kuliner) {
            $kuliner->slug = Str::slug($kuliner->nama_restoran);
            
            // Pastikan slug unik
            $originalSlug = $kuliner->slug;
            $counter = 1;
            while (static::where('slug', $kuliner->slug)->exists()) {
                $kuliner->slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        });

        static::updating(function ($kuliner) {
            if ($kuliner->isDirty('nama_restoran')) {
                $kuliner->slug = Str::slug($kuliner->nama_restoran);
                
                // Pastikan slug unik
                $originalSlug = $kuliner->slug;
                $counter = 1;
                while (static::where('slug', $kuliner->slug)->where('id', '!=', $kuliner->id)->exists()) {
                    $kuliner->slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
