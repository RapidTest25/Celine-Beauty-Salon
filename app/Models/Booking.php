<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'stylist',
        'location',
        'date',
        'time',
        'notes',
        'status',
        'payment_status',
        'payment_proof',
        'payment_method',
        'home_address',
        'final_price',
        'voucher_code',
        'voucher_discount',
        'original_price',
        'admin_notes',
        'payment_validated_at',
        'validated_by',
        'is_home_service',
        'snap_token',
        'midtrans_transaction_id',
        'midtrans_payment_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
