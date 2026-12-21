<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageContentSetting extends Model
{
    protected $table = 'homepage_content_settings';

    protected $fillable = [
        'featured_article_id',
        'spotlight_article_id',
        'video_one_id',
        'video_two_id',
    ];

    public function featuredArticle()
    {
        return $this->belongsTo(Article::class, 'featured_article_id');
    }

    public function spotlightArticle()
    {
        return $this->belongsTo(Article::class, 'spotlight_article_id');
    }

    public function videoOne()
    {
        return $this->belongsTo(HomepageVideo::class, 'video_one_id');
    }

    public function videoTwo()
    {
        return $this->belongsTo(HomepageVideo::class, 'video_two_id');
    }
}
