<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfStat extends Model
{
    use HasFactory;

    protected $table = 'pdf_stats';
    protected $fillable = ['year', 'pdf_url', 'title', 'count'];
}
