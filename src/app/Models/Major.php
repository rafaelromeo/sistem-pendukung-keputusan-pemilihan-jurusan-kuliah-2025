<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $fillable = [
        'name',
        'category', // IPA, IPS, Teknik, dll
        'description',
    ];

    public function recommendationLogs()
    {
        return $this->hasMany(RecommendationLog::class, 'recommended_major_id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'recommended_major_id');
    }
}
