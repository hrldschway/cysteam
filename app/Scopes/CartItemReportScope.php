<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class CartItemReportScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {           
        $builder->whereHas('cart', function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->where('is_key_account', 0);
            });
        });
    }
}
