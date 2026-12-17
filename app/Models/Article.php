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

    protected $fillable = [
        'author_id',
        'tags',
        'title',
        'subtitle',
        'slug',
        'title_image',
        'half_image',
        'content_image',
        'image_caption',
        'keywords',
        'introduction',
        'content',
        'category',
        'status',
        'views',
        'created_at',
        'p_color',
        'a_color',
        'section_bg',
        'print_count',
    ];

    // Article category
    public function articleCategory()
    {
        return $this->belongsTo(Category::class, 'category', 'id');
    }

    // Article authors
    public function authors()
    {
        return $this->belongsToMany(
            User::class,
            'article_user',
            'article_id',
            'user_id'
        );
    }

    // Legacy relationship: retain for existing code
    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'article_tag',
            'article_id',
            'tag_id'
        );
    }

    // New article tags relationship
    public function articleTags()
    {
        return $this->belongsToMany(
            Tag::class,
            'article_tag',
            'article_id',
            'tag_id'
        );
    }

    /**
     * Generate the canonical frontend URL
     * according to the article category.
     */
    public function getFrontendUrlAttribute()
    {
        $categorySlug = $this->relationLoaded('articleCategory')
            ? optional($this->articleCategory)->slug
            : $this->articleCategory()->value('slug');

        $slug = $this->slug;

        switch ($categorySlug) {

            case 'backgrounders':
                return url('/backgrounders/' . $this->id . '/' . $slug);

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
