<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subtopic extends Model
{
    use HasFactory;

    public const STATUS_LABELS = [
        'not_started' => 'Belum Mulai',
        'in_progress' => 'Sedang Dipelajari',
        'understood' => 'Paham Konsep',
        'exam_ready' => 'Siap Ujian',
    ];

    protected $fillable = [
        'topic_id',
        'slug',
        'title',
        'summary_md',
        'detail_md',
        'key_points',
        'mastery_status',
        'confidence_score',
        'target_date',
        'last_studied_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'key_points' => 'array',
            'target_date' => 'date',
            'last_studied_at' => 'datetime',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class)->orderBy('sort_order');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(StudyNote::class)->latest();
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->mastery_status] ?? 'Belum Mulai';
    }
}
