<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'name', 'description', 'monthly_price', 'annual_price', 'status','plan_gateway_id'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}
