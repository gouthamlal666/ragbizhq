<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $guarded = [];

    protected $casts = ['topics' => 'array', 'is_published' => 'boolean'];

    public function getUrlAttribute(): string
    {
        return url('/podcast/'.$this->slug);
    }

    public function getThumbnailAttribute(): string
    {
        return "https://i.ytimg.com/vi/{$this->video_id}/hqdefault.jpg";
    }
}
