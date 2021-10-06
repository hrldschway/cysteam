<?php

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use Carbon\Carbon;
use Illuminate\Support\Str;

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
    function applyTax($value = 0, $isRounded = false) {
        if($isRounded) {
            return round($value * getBaseValueWithTax(), 2);
        }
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

if(!function_exists('companyDetails')) {
    function companyDetails($companyDetailKey) {
        $companyDetailKey = Str::upper($companyDetailKey);
        $companyDetail = CompanyDetail::where('type', CompanyDetailType::getValue($companyDetailKey))
            ->first();

        return object_get($companyDetail, 'content', null);
    }
}

if(!function_exists('companyPurchaseOrderDetails')) {
    function companyPurchaseOrderDetails($companyPurchaseOrderDetailKey) {
        $companyPurchaseOrderDetailKey = Str::upper($companyPurchaseOrderDetailKey);
        $companyPurchaseOrderDetail = CompanyDetail::where('type', PurchaseOrderDetailType::getValue($companyPurchaseOrderDetailKey))
            ->first();

        return object_get($companyPurchaseOrderDetail, 'content', null);
    }
}

if(!function_exists('companyReceiptDetails')) {
    function companyReceiptDetails($companyReceiptDetailKey) {
        $companyReceiptDetailKey = Str::upper($companyReceiptDetailKey);
        $companyReceiptDetail = CompanyDetail::where('type', ReceiptDetailType::getValue($companyReceiptDetailKey))
            ->first();

        return object_get($companyReceiptDetail, 'content', null);
    }
}

if(!function_exists('isValidDate')) {
    function isValidDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
};

if(!function_exists('filterByDate')) {
    function filterByDate($query, $columnName = 'receipt_date') {
        if(isValidDate(request()->start) && isValidDate(request()->end)) {
            $query->whereDate($columnName, '>=', request()->start)
                ->whereDate($columnName, '<=', request()->end);
        } else {
            $query->whereDate($columnName, Carbon::today());
        }

        return $query;
    }
}

if(!function_exists('trimTrailingZeroes')) {
    function trimTrailingZeroes($nbr) {
        return strpos($nbr,'.')!==false ? rtrim(rtrim($nbr,'0'),'.') : $nbr;
    }
}