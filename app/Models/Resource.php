<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'subtopic_id',
        'title',
        'description',
        'type',
        'file_path',
        'original_filename',
        'external_url',
        'file_ext',
        'file_size',
        'last_page',
        'total_pages',
        'priority_tier',
        'is_read',
        'source_hash',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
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

    public function notes(): HasMany
    {
        return $this->hasMany(StudyNote::class)->latest();
    }

    public function humanFileSize(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return '-';
        }

        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 2).' MB';
    }

    public function tierLabel(): string
    {
        return match ($this->priority_tier) {
            'skb_core' => 'Core SKB CAT',
            'prakom_2027' => 'Bekal JF Prakom 2027',
            default => 'Referensi',
        };
    }
}
