<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line in the admin Activity logs. Read-only after it is written:
 * use App\Services\ActivityLogger to create entries.
 */
class Log extends Model
{
    protected $table = 'logs';
    protected $primaryKey = 'logs_id';

    protected $fillable = [
        'user_id',
        'action',
        'dateTime',
    ];

    protected $casts = [
        'dateTime' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function getCodeAttribute(): string
    {
        return 'LOG-'.str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Filters from the Logs page and the CSV export: user, from, to, q.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['user'] ?? null, fn ($q, $userId) => $q->where('user_id', $userId))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->where('dateTime', '>=', $from.' 00:00:00'))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->where('dateTime', '<=', $to.' 23:59:59'))
            ->when($filters['q'] ?? null, fn ($q, $text) => $q->where('action', 'like', '%'.addcslashes($text, '%_\\').'%'));
    }
}
