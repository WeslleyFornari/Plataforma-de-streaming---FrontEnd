<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;
    protected $fillable = ['company_id', 'title', 'link', 'media_desktop_id', 'media_mobile_id', 'video_code'];

    public function midiaDinamica($collum)
    {
        return $this->hasOne(Media::class, 'id', $collum)->first();
    }
    public function mediaDesktop()
    {
        return $this->belongsTo(Media::class, 'media_desktop_id');
    }

}
