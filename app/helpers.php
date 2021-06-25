<?php

if(!function_exists('getTax')) {
    function getTax()
    {
        return floatval(env('TAX')) ? floatval(env('TAX')) : 0;
    }
}

if(!function_exists('getBaseValueWithTax')) {
    function getBaseValueWithTax()
    {
        return 1 + getTax();
    }
}

if(!function_exists('applyTax')) {
    function applyTax($value = 0)
    {
        return $value * getBaseValueWithTax();
    }
}

if(!function_exists('getVatAmount')) {
    function getVatAmount($value = 0)
    {
        return ($value / getBaseValueWithTax()) * getTax();
    }
}