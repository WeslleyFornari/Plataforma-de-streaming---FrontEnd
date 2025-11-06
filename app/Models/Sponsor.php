<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $table = 'sponsors';

    protected $fillable = ['company_id', 'name', 'media_mobile_id', 'media_desktop_id','link_url', 'status'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getValidFromFormattedAttribute() {
        return $this->valid_from ? \Carbon\Carbon::parse($this->valid_from)->format('d/m/Y') : '';
    }
    
    public function getValidUntilFormattedAttribute() {
        return $this->valid_until ? \Carbon\Carbon::parse($this->valid_until)->format('d/m/Y') : '';
    }
   
    public function midiaDinamica($collum)
    {
        return $this->hasOne(Media::class, 'id', $collum)->first();
    }
    public function mediaDesktop()
    {
        return $this->belongsTo(Media::class, 'media_desktop_id');
    }
    public function mediaMobile()
    {
        return $this->belongsTo(Media::class, 'media_mobile_id');
    }
}

