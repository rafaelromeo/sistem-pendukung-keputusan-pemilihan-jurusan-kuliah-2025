<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $fillable = [
        'name', // contoh: nilai, minat, bakat
        'weight', // bobot kriteria
    ];

    public function recommendationLogs()
    {
        return $this->hasMany(RecommendationLog::class);
    }
}
