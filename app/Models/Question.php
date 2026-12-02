<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'subtopic_id',
        'q_type',
        'session_pack',
        'stem',
        'options',
        'correct_answer',
        'explanation_md',
        'source_ref',
        'difficulty',
        'flashcard_confidence',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function subtopic(): BelongsTo
    {
        return $this->belongsTo(Subtopic::class);
    }
}
