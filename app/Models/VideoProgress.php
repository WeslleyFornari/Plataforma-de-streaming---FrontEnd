<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoProgress extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'episode_id', 'progress', 'percentage'];

    public function episode()
    {
        return $this->hasOne(Episode::class, 'id', 'episode_id');
    }

    public function getCompletionPercentage()
    {
        if (!$this->episode || !$this->episode->duration) {
            return 0; 
        }
    
        $durationInSeconds = $this->episode->getDurationInSeconds();
        
        if ($durationInSeconds === 0) {
            return 0; 
        }
        
        $percentage = ($this->progress / $durationInSeconds) * 100;
        return ceil($percentage); 
    }

}
