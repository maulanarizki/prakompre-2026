<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phase_code',
        'title',
        'start_date',
        'end_date',
        'description',
        'status',
        'is_critical',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_critical' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function daysRemaining(): ?int
    {
        $target = $this->end_date ?? $this->start_date;
        if (! $target) {
            return null;
        }

        return (int) Carbon::today()->diffInDays($target, false);
    }
}
