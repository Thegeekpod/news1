<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title_bn',
        'youtube_url',
        'duration',
        'thumbnail_url'
    ];

    public function getThumbnailUrlAttribute($value)
    {
        if (!$value) {
            return null;
        }
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        return asset($value);
    }

    public function getTitleAttribute()
    {
        return $this->attributes['title_bn'] ?? null;
    }

    public function getYoutubeEmbedUrlAttribute()
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $this->youtube_url, $match)) {
            return 'https://www.youtube.com/embed/' . $match[1];
        }

        return $this->youtube_url;
    }
}
