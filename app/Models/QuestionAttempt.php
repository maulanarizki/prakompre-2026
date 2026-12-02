<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topic_id',
        'mode',
        'session_pack',
        'total_questions',
        'correct_count',
        'score',
        'duration_seconds',
        'answers_json',
        'breakdown_json',
        'weak_topics_json',
        'wrong_question_ids_json',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'answers_json' => 'array',
            'breakdown_json' => 'array',
            'weak_topics_json' => 'array',
            'wrong_question_ids_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}
