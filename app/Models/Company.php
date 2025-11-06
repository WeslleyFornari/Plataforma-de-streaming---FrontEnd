<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'cnpj',
        'address',
        'status'
    ];

    public function podcasts()
    {
        return $this->hasMany(Podcast::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }
    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }
    public function plans()
    {
        return $this->hasMany(Plan::class);
    }
    public function sponsors()
    {
        return $this->hasMany(Sponsor::class);
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function media()
    {
        return $this->hasMany(Media::class);
    }
    public function getStatusAttribute($value)
    {
        return $value === 'active' ? 'ativo' : 'inativo';
    }
}
