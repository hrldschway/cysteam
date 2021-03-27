<?php

namespace App\Helpers;

class AttributeAccessorHelper
{
    public static function format_quantity($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value) || $value < 0) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        }
        
        return $value;
    }
}