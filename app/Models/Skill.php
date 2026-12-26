<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'category',
        'target',
        'status',
    ];

    public function learningLogs(): HasMany
    {
        return $this->hasMany(LearningLog::class);
    }
}
