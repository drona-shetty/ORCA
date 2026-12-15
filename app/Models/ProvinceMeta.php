<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProvinceMeta extends Model
{
    use HasFactory;
    protected $table = "provinces_meta";
    protected $fillable = ['province_id', 'meta_key', 'meta_description'];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }
}
