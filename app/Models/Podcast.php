<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Podcast extends Model
{
    protected $fillable = ['company_id', 'category_id', 'title', 'description', 'media_desktop_id', 'media_mobile_id', 'status'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
    public function mediaDesktop()
    {
        return $this->belongsTo(Media::class, 'media_desktop_id');
    }

    public function mediaMobile()
    {
        return $this->belongsTo(Media::class, 'media_mobile_id');
    }
    public function midiaDinamica($collum)
    {
        return $this->hasOne(Media::class, 'id', $collum)->first();
    }
}