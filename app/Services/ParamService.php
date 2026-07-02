<?php

namespace App\Services;

use App\Models\Param;
use Illuminate\Support\Collection;

class ParamService
{
    public static function store(array $data): Param
    {
        return Param::create($data);
    }

    public static function update(Param $param, array $data): Param
    {
        $param->update($data);
        return $param->refresh();
    }

    public static function indexByCategories(Collection $categoryChildren): Collection
    {
        $collect = collect([]);

        foreach ($categoryChildren->load('paramProducts')->pluck('paramProducts') as $paramProducts) {
            $collect = $collect->merge($paramProducts->toArray());
        }

        $params = Param::whereIn('id', $collect->pluck('param_id')->unique())->get();
        $collect = $collect->groupBy('param_id');

        foreach ($params as $param) {
            $param->param_values = $collect[$param->id]
                ->unique('value')
                ->sortBy('value')
                ->pluck('value')
                ->toArray();
        }

        return $params;
    }
}
