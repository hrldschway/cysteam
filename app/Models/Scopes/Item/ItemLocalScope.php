<?php

namespace App\Models\Scopes\Item;

use Illuminate\Database\Eloquent\Builder;

trait ItemLocalScope
{
    public function scopeAvailable(Builder $builder, $filterAvailable = true)
    {
        return $builder->where('is_available', $filterAvailable);
    }

    public function scopeActive(Builder $builder, bool $filterActive = true)
    {
        return $builder->where('is_active', $filterActive);
    }
}
