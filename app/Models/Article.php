<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';
    // Legacy columns remain temporarily required by the existing database schema; new code writes empty placeholders only.
    protected $fillable = ['author_id', 'tags', 'title', 'subtitle', 'slug', 'title_image', 'half_image', 'content_image', 'image_caption', 'keywords',
        'introduction', 'content', 'category', 'status', 'views', 'created_at', 'p_color', 'a_color', 'section_bg'];

    public function articleCategory()
    {
        return $this->belongsTo(Category::class, 'category', 'id');
    }

    public function authors()
    {
        return $this->belongsToMany(User::class, 'article_user', 'article_id', 'user_id');
    }

    public function articleTags()
    {
        return $this->belongsToMany(Tag::class, 'article_tag', 'article_id', 'tag_id');
    }

    public function eventPageSpeakers()
    {
        return $this->hasMany(EventPageSpeaker::class, 'article_id')
            ->orderBy('sequence_no')
            ->orderBy('id');
    }
}
