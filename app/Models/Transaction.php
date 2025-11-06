<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['token', 'user_id', 'episode_id', 'plan_id', 'cart_id', 'amount','discount_amount','net_amount', 'type', 'status','transaction_id', 'qr_code', 'qr_code_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function coupon(){
        return $this->hasOne(CouponTransaction::class,'transaction_id','id');
    }

}
