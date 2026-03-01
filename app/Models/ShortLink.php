<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * @method static Builder withClickStats()
 * @method static Builder where(string $column, mixed $value)
 * @method static Builder whereNotNull(string $column)
 * @method static ShortLink|null find(int $id)
 * @method static ShortLink findOrFail(int $id)
 * @method static ShortLink firstOrFail()
 * @method static ShortLink create(array $attributes)
 * @method static \Illuminate\Database\Eloquent\Collection all()
 * @method static Builder latest()
 * @method static Builder withCount(string $relation)
 * @method static Builder with(array|string $relations)
 * @property string $short_url
 * @property string $original_url
 * @property string $short_code
 * @property string|null $email
 * @property bool $is_active
 * @property int $clicks_count
 * @property Collection $browser_stats
 * @property Collection $top_referrers
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class ShortLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_url',
        'short_code',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function clicks(): HasMany
    {
        return $this->hasMany(LinkClick::class);
    }

    public function getShortUrlAttribute(): string
    {
        return url($this->short_code);
    }

    public function getBrowserStatsAttribute(): Collection
    {
        return $this->clicks
            ->groupBy('browser')
            ->map(fn($group) => $group->count())
            ->sortDesc();
    }

    public function getTopReferrersAttribute(): Collection
    {
        return $this->clicks
            ->whereNotNull('referrer_url')
            ->groupBy('referrer_url')
            ->map(fn($group) => $group->count())
            ->sortDesc()
            ->take(5);
    }

    public function scopeWithClickStats(Builder $query): Builder
    {
        return $query
            ->withCount('clicks')
            ->with(['clicks' => fn($q) => $q->select('short_link_id', 'browser', 'referrer_url')]);
    }
}
