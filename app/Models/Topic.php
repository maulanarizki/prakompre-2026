<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'slug',
        'category',
        'title',
        'short_label',
        'summary_md',
        'priority_weight',
        'focus_phase',
        'sort_order',
    ];

    public function subtopics(): HasMany
    {
        return $this->hasMany(Subtopic::class)->orderBy('sort_order');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class)->orderBy('sort_order');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function masteryPercent(): int
    {
        $subtopics = $this->relationLoaded('subtopics') ? $this->subtopics : $this->subtopics()->get();
        $total = $subtopics->count();

        if ($total === 0) {
            return 0;
        }

        $scoreMap = [
            'not_started' => 0,
            'in_progress' => 35,
            'understood' => 75,
            'exam_ready' => 100,
        ];

        $sum = $subtopics->sum(fn (Subtopic $sub) => $scoreMap[$sub->mastery_status] ?? 0);

        return (int) round($sum / $total);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'inti' => 'Pokok Materi SKB CAT (MenPANRB 2024)',
            'prakom_2027' => 'Bekal JF Pranata Komputer BPS 2027',
            default => ucfirst($this->category),
        };
    }
}
