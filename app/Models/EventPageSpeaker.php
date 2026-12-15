<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPageSpeaker extends Model
{
    use HasFactory;

    protected $table = 'event_page_speakers';

    protected $fillable = [
        'article_id',
        'name',
        'designation',
        'organisation',
        'image',
        'biography',
        'sequence_no',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
