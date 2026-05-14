<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'min_amount',
        'usage_limit',
        'used_count',
        'valid_from',
        'valid_until',
        'active'
    ];
    
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'active' => 'boolean',
        'value' => 'decimal:2',
        'min_amount' => 'decimal:2'
    ];
    
    public function getValidFromAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }
    
    public function getValidUntilAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }
    
    public function checkIfValid($orderAmount = 0)
    {
        return $this->active 
            && $this->valid_from <= Carbon::now()
            && $this->valid_until >= Carbon::now()
            && ($this->usage_limit === null || $this->used_count < $this->usage_limit)
            && $orderAmount >= $this->min_amount;
    }
    
    public function calculateDiscount($amount)
    {
        if (!$this->checkIfValid($amount)) {
            return 0;
        }
        
        if ($this->type === 'percentage') {
            return ($amount * $this->value) / 100;
        }
        
        return min($this->value, $amount); // Fixed amount, but not more than total
    }
    
    public function getFormattedDiscountAttribute()
    {
        if ($this->type === 'percentage') {
            return $this->value . '%';
        }
        
        return 'Rp ' . number_format($this->value, 0, ',', '.');
    }
    
    public function getRemainingUsageAttribute()
    {
        if ($this->usage_limit === null) {
            return 'Unlimited';
        }
        
        return max(0, $this->usage_limit - $this->used_count);
    }
    
    public function getUsageStatusAttribute()
    {
        if ($this->usage_limit === null) {
            return $this->used_count . ' / Unlimited';
        }
        
        return $this->used_count . ' / ' . $this->usage_limit;
    }
}
