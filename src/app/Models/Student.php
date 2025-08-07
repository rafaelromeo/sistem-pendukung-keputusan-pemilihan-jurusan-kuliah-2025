<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'interest', // minat
        'score_avg', // nilai rata-rata
    ];

    public function recommendationLogs()
    {
        return $this->hasMany(RecommendationLog::class);
    }
}
