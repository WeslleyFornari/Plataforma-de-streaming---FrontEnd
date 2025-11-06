<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItens extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'episode_id', 'quantity', 'unit_price'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }

}
