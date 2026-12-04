<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelectionBenchmark extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_file',
        'source_hash',
        'year',
        'institution',
        'formation_name',
        'location',
        'formation_type',
        'participant_no',
        'participant_name',
        'education',
        'gpa',
        'twk',
        'tiu',
        'tkp',
        'skd_total',
        'skd_scale_100',
        'skd_weighted',
        'skb_total',
        'skb_weighted',
        'skb_breakdown_json',
        'final_score',
        'status_code',
        'status_label',
        'is_passed',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'gpa' => 'float',
            'twk' => 'integer',
            'tiu' => 'integer',
            'tkp' => 'integer',
            'skd_total' => 'integer',
            'skd_scale_100' => 'float',
            'skd_weighted' => 'float',
            'skb_total' => 'float',
            'skb_weighted' => 'float',
            'skb_breakdown_json' => 'array',
            'final_score' => 'float',
            'is_passed' => 'boolean',
        ];
    }

    public function statusBadgeClass(): string
    {
        if (in_array($this->status_code, ['P/L', 'L'], true)) {
            return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300';
        }

        if ($this->is_passed) {
            return 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300';
        }

        if ($this->status_code === 'TH') {
            return 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300';
        }

        return 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300';
    }

    public function skbSummary(): string
    {
        $parts = $this->skb_breakdown_json ?? [];
        if (empty($parts)) {
            return 'SKB Total: '.number_format((float) $this->skb_total, 2);
        }

        return collect($parts)
            ->map(fn (array $p) => ($p['method'] ?? 'SKB').': '.($p['scale_100'] ?? $p['raw'] ?? '-').' ('.$p['weight'].')')
            ->implode(' • ');
    }

    public function explicitCatScale100(): ?float
    {
        foreach (($this->skb_breakdown_json ?? []) as $part) {
            $method = strtoupper((string) ($part['method'] ?? ''));
            if (str_contains($method, 'CAT')) {
                return isset($part['scale_100']) ? (float) $part['scale_100'] : null;
            }
        }

        return null;
    }

    public function hasExplicitCatScore(): bool
    {
        return $this->explicitCatScale100() !== null;
    }

    public function catWeightedScore(): ?float
    {
        $cat = $this->explicitCatScale100();

        return $cat !== null ? round($cat * 0.60, 3) : null;
    }

    public function catOnlyFinalScore(): ?float
    {
        $cat60 = $this->catWeightedScore();

        return $cat60 !== null ? round(((float) $this->skd_weighted) + $cat60, 3) : null;
    }

    public function comparableSkb100(): float
    {
        return $this->explicitCatScale100() ?? (float) $this->skb_total;
    }

    public function comparableSkbWeighted(): float
    {
        return $this->catWeightedScore() ?? (float) $this->skb_weighted;
    }

    public function comparableFinalScore(): float
    {
        return $this->catOnlyFinalScore() ?? (float) $this->final_score;
    }
}
