<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'skill_id',
        'learned_on',
        'duration_minutes',
        'notes',
    ];

    protected $casts = [
        'learned_on' => 'date',
    ];

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }
}
