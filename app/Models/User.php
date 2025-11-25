<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi dengan produk-produk yang dibuat user
    public function tours()
    {
        return $this->hasMany(Tour::class, 'created_by');
    }

    public function kuliners()
    {
        return $this->hasMany(Kuliner::class, 'created_by');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    public function kerajinans()
    {
        return $this->hasMany(Kerajinan::class, 'created_by');
    }

    public function tourGuides()
    {
        return $this->hasMany('App\Models\TourGuide', 'created_by');
    }
}
