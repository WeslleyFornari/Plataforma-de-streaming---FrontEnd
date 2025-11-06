<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Episode extends Model
{
    protected $fillable = ['podcast_id', 'title', 'duration', 'price', 'description', 'media_desktop_id', 'media_mobile_id', 'status', 'video_id'];

    public function podcast()
    {
        return $this->belongsTo(Podcast::class);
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
    public function video()  {
        return $this->hasOne(Video::class, 'id', 'video_id');
    }
    public function getShortDescriptionAttribute()
    {
        return Str::limit($this->description, 60, '...');
    }
    public function getDurationInSeconds()
    {
        $parts = explode(':', $this->duration);
    
        if (count($parts) === 3) {
            return ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
        }
    
        if (count($parts) === 2) {
            return ($parts[0] * 60) + $parts[1];
        }
    
        return 0; 
    }

    public function getFormattedDurationAttribute()
    {
        $duration = $this->duration;

        if (preg_match('/^(\d{1,2}):(\d{2}):(\d{2})$/', $duration, $matches)) {
            $hours = (int) $matches[1];
            $minutes = (int) $matches[2];
            $seconds = (int) $matches[3];

            if ($hours == 0) {
                return sprintf("%dm", $minutes);
            }
            return sprintf("%dH%dm", $hours, $minutes);
        } 

        elseif (preg_match('/^(\d{1,2}):(\d{2})$/', $duration, $matches)) {
            $minutes = (int) $matches[1];
            $seconds = (int) $matches[2];

            if ($minutes < 60) {
                return sprintf("%dm", $minutes);
            }

            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;
            return sprintf("%dH%dm", $hours, $remainingMinutes);
        }

        elseif (is_numeric($duration)) {
            $minutes = (int)$duration;
            if ($minutes < 60) {
                return sprintf("%dm", $minutes);
            }

            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;
            return sprintf("%dH%dm", $hours, $remainingMinutes);
        }

        return $duration;
    }
}