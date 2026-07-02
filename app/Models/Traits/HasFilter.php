<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

trait HasFilter
{
    public function scopeFilter(Builder $builder, $data): Builder
    {
        $className = 'App\\Models\\Traits\\' . class_basename($this) . 'Filter';

        if (class_exists($className)) {
            return (new $className())->apply($builder, $data);
        }

        Log::warning('Filter class not found', [
            'class' => $className,
            'model' => get_class($this)
        ]);

        return $builder;
    }
}


