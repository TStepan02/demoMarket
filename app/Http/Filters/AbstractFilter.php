<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AbstractFilter
{
    protected array $keys = [];

    public function apply(Builder $builder, array $data): Builder
    {
        foreach ($this->keys as $key) {
            if (isset($data[$key])) {
                $methodName = Str::camel($key);

                if (method_exists($this, $methodName) && is_callable([$this, $methodName])) {
                    $this->$methodName($builder, $data[$key]);
                } else {
                    Log::warning("Method {$methodName} not found in " . get_class($this));
                }
            }
        }

        return $builder;
    }
}
