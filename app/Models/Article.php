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

    public function eventSpeakers()
    {
        return $this->belongsToMany(User::class, 'article_speakers', 'article_id', 'user_id')
            ->withPivot('sequence_no')
            ->orderBy('article_speakers.sequence_no')
            ->orderBy('users.name');
    }

    public function articleTags()
    {
        return $this->belongsToMany(Tag::class, 'article_tag', 'article_id', 'tag_id');
    }

    // Legacy relation retained while existing speaker records are being phased out.
    public function eventPageSpeakers()
    {
        return $this->hasMany(EventPageSpeaker::class, 'article_id')
            ->orderBy('sequence_no')
            ->orderBy('id');
    }
    /**
     * Canonical public URL for this article, based on its category.
     * Category-specific article types retain their dedicated endpoints.
     */
    public function getFrontendUrlAttribute()
    {
        $categorySlug = $this->relationLoaded('articleCategory')
            ? optional($this->articleCategory)->slug
            : $this->articleCategory()->value('slug');

        $slug = $this->slug;

        switch ($categorySlug) {
            case 'backgrounders':
                return url('/featured/' . $this->id . '/' . $slug);
            case 'cicm':
                return url('/article/' . $slug);
            case 'events':
                return url('/events/' . $slug);
            case 'infographics':
                return url('/infographics/' . $slug);
            case 'central-committee':
                return url('/centralcommittee/20cc/' . $slug);
            case 'special-report':
                return url('/specialreport/' . $slug);
            default:
                return url('/article/' . $this->id . '/' . $slug);
        }
    }
}
