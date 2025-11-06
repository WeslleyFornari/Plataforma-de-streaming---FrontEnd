<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'code', 'discount_amount', 'discount_percentage', 'max_uses', 'valid_from', 'valid_until', 'status'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function UsedCoupon() {
        $uses_made = $this->hasMany(CouponTransaction::class, 'coupon_id', 'id')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'completed');
            })
            ->count();
    
        $remaining_uses = intval($this->max_uses) - $uses_made;
    
        return max(0, $remaining_uses);
    }
    
}
