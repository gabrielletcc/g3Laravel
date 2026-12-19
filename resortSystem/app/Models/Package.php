<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $table = 'packages';
    protected $primaryKey = 'package_id';

    protected $fillable = [
        'package_name',
        'description',
        'price',
        'inclusions_details',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'package_id', 'package_id');
    }

    /**
     * inclusions_details holds one inclusion per line (the customer pages read
     * it the same way). Older comma-separated values are split on commas.
     *
     * @return array<int, string>
     */
    public function getInclusionsListAttribute(): array
    {
        $text = (string) $this->inclusions_details;
        $parts = str_contains($text, "\n") ? preg_split('/\R/', $text) : explode(',', $text);

        return array_values(array_filter(array_map('trim', $parts), 'strlen'));
    }
}
