<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'company_id', 'description', 'media_desktop_id', 'media_mobile_id', 'status'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function mediaDesktop()
    {
        return $this->hasOne(Media::class, 'id', 'media_desktop_id');
    }
    public function mediaMobile()
    {
        return $this->hasOne(Media::class, 'id', 'media_mobile_id');
    }
    public function midiaDinamica($collum)
    {
        return $this->hasOne(Media::class, 'id', $collum)->first();
    }
    public function podcasts()
    {
        return $this->hasMany(Podcast::class);
    }

}