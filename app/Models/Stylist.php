<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stylist extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'email', 
        'phone',
        'specialty',
        'bio',
        'image',
        'rating',
        'experience_years',
        'active',
        'available_services'
    ];
    
    protected $casts = [
        'available_services' => 'array',
        'active' => 'boolean',
        'rating' => 'decimal:2'
    ];
    
    public function services()
    {
        return $this->belongsToMany(Service::class, 'stylist_services');
    }
    
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
