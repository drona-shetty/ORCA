<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomepageVideo extends Model
{
    protected $table = 'homepage_videos';

    protected $fillable = [
        'title',
        'source_type',
        'video_path',
        'video_url',
        'thumbnail_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getVideoSrcAttribute()
    {
        if ($this->source_type === 'upload' && $this->video_path) {
            return Storage::disk('public')->url($this->video_path);
        }

        return $this->video_url;
    }

    public function getThumbnailSrcAttribute()
    {
        return $this->thumbnail_path
            ? Storage::disk('public')->url($this->thumbnail_path)
            : null;
    }
}
