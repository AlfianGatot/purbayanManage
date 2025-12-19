<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'place',
        'description',
        'duration',
        'status',
        'order_index',
    ];

    /**
     * Relasi ke Tour
     */
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Scope untuk mengurutkan berdasarkan order_index
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index');
    }

    /**
     * Get status display name
     */
    public function getStatusDisplayAttribute()
    {
        if ($this->status === 'Mulai') {
            return 'Mulai';
        } elseif ($this->status === 'Selesai') {
            return 'Selesai';
        } else {
            return 'Point ' . $this->status;
        }
    }
}
