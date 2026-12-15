<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProvinceMeta;

class Province extends Model
{
    use HasFactory;
    protected $table = "provinces";
    protected $fillable = ['name'];

    public function meta()
    {
        return $this->hasMany(ProvinceMeta::class, 'province_id','id');
    }
}
