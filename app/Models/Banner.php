<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'title', 'cta_text', 'media_desktop_id', 'media_mobile_id', 'type', 'valid_from', 'valid_until', 'link_url', 'status', 'sponsor_id'];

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
    public function sponsor()
    {
        return $this->belongsTo(Sponsor::class, 'sponsor_id');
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
