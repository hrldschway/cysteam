<?php

if(!function_exists('getTax')) {
    function getTax() {
        return floatval(env('TAX')) ? floatval(env('TAX')) : 0;
    }
}

if(!function_exists('getBaseValueWithTax')) {
    function getBaseValueWithTax() {
        return 1 + getTax();
    }
}

if(!function_exists('applyTax')) {
    function applyTax($value = 0) {
        return $value * getBaseValueWithTax();
    }
}

if(!function_exists('getVatAmount')) {
    function getVatAmount($value = 0) {
        return ($value / getBaseValueWithTax()) * getTax();
    }
}

if(!function_exists('getDecimalValue')) {
    function getDecimalValue($value = 0) {
        return (float) preg_replace("/[^0-9.]/", "", $value);
    }
}

if(!function_exists('convertNumberStringsToDecimal')) {
    function convertNumberStringsToDecimal($numbers) {
        $numbers = !empty($numbers) ? $numbers : [];
        
        $numberStrings = [];

        foreach($numbers as $key => $adjustQuantity) {
            $numberStrings[$key] = getDecimalValue($adjustQuantity);
        }

        return $numberStrings;
    }
}