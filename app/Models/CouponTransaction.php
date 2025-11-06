<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['coupon_id', 'transaction_id'];

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

}
