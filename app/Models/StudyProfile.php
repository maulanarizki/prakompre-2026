<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'formation_title',
        'agency',
        'education_major',
        'avatar_path',
        'skd_2024_twk',
        'skd_2024_tiu',
        'skd_2024_tkp',
        'skd_2024_participant_no',
        'skd_2024_cert_no',
        'skd_2024_exam_date',
        'use_skd_2024',
        'nik_verified',
        'education_level_verified',
        'skd_certificate_path',
        'sscasn_status',
        'target_skb_cat',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'skd_2024_exam_date' => 'date',
            'use_skd_2024' => 'boolean',
            'nik_verified' => 'boolean',
            'education_level_verified' => 'boolean',
            'target_skb_cat' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasSkdScores(): bool
    {
        return $this->skd_2024_twk !== null
            && $this->skd_2024_tiu !== null
            && $this->skd_2024_tkp !== null;
    }

    public function skdTotal(): int
    {
        return (int) (($this->skd_2024_twk ?? 0) + ($this->skd_2024_tiu ?? 0) + ($this->skd_2024_tkp ?? 0));
    }

    public function passesPassingGrade2026(): ?bool
    {
        if (! $this->hasSkdScores()) {
            return null;
        }

        $pg = config('prakom.passing_grade_2026_umum');

        return $this->skd_2024_twk >= $pg['twk']
            && $this->skd_2024_tiu >= $pg['tiu']
            && $this->skd_2024_tkp >= $pg['tkp'];
    }

    public function isEligibleForSkd2024Reuse(): bool
    {
        return $this->use_skd_2024
            && $this->nik_verified
            && $this->education_level_verified
            && $this->passesPassingGrade2026() === true;
    }

    public function skdScale100(): float
    {
        $maxTotal = (int) config('prakom.passing_grade_2026_umum.max_total', 550);

        return round(($this->skdTotal() / $maxTotal) * 100, 2);
    }

    /**
     * Proyeksi nilai akhir CPNS BPS (Full CAT BKN):
     * SKD (40%) + SKB 100% CAT BKN (60%).
     *
     * @return array<string, float>
     */
    public function projectedFinalScore(): array
    {
        $weights = config('prakom.weights');
        $skd100 = $this->hasSkdScores() ? $this->skdScale100() : 0.0;
        $skbCat = (float) $this->target_skb_cat;

        $skdPart = round($skd100 * (float) $weights['skd'], 2);
        $catPart = round($skbCat * (float) $weights['skb_cat_effective'], 2);
        $totalFinal = round($skdPart + $catPart, 2);

        return [
            'skd_100' => $skd100,
            'skd_weighted' => $skdPart,
            'skb_cat_weighted' => $catPart,
            'target_skb_cat' => round($skbCat, 2),
            'total_final' => $totalFinal,
        ];
    }
}
