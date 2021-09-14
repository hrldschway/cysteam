<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class AttributeAccessorHelper
{
    public static function format_quantity($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value) || $value < 0) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return round($whole, 3);
            }
        }
        
        return round($value, 3);
    }

    public static function getTotalSizeQuantity($sizes)
    {
        $totalSizeQuantity = 0;
        
        foreach($sizes as $size) {
            $totalSizeQuantity += ($size->quantity * object_get($size->pivot, 'total', $size->pivot_total));
        }

        return AttributeAccessor::format_quantity($totalSizeQuantity);
    }

    public static function getPieceQuantity($sizes, Model $model, $totalQuantityName = 'quantity')
    {
        $totalSizeQuantity = AttributeAccessor::getTotalSizeQuantity($sizes);
        if($model->{$totalQuantityName} > $totalSizeQuantity) {
            $quantity = $model->{$totalQuantityName} - $totalSizeQuantity;
            return AttributeAccessor::format_quantity($quantity);
        }
        return 0;
    }

    public static function divnum($numerator, $denominator)
    {
        return $denominator == 0 ? 0 : ($numerator / $denominator);
    }
}