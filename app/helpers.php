<?php

if(!function_exists('getTaxInDecimal')) {
    function getTaxInDecimal()
    {
        $vat = floatval(env('TAX')) ? floatval(env('TAX')) : 0;
        return $vat / 100;
    }
}

if(!function_exists('getBaseValueWithTax')) {
    function getBaseValueWithTax()
    {
        return 1 + getTaxInDecimal();
    }
}

if(!function_exists('applyTax')) {
    function applyTax($value = 0)
    {
        return round($value * getBaseValueWithTax(), 2);
    }
}

if(!function_exists('getVatAmount')) {
    function getVatAmount($value = 0)
    {
        return ($value / getBaseValueWithTax()) * getTaxInDecimal();
    }
}