<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const OTHERS = 'Others';

    protected $fillable = ['industry_id', 'name', 'can_be_online', 'description_template', 'is_active'];

    protected function casts(): array
    {
        return ['can_be_online' => 'boolean', 'is_active' => 'boolean'];
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
