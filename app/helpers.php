<?php

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Riskihajar\Terbilang\Facades\Terbilang;

if (!function_exists('getTax')) {
    function getTax()
    {
        return floatval(env('TAX')) ? floatval(env('TAX')) : 0;
    }
}

if (!function_exists('getBaseValueWithTax')) {
    function getBaseValueWithTax()
    {
        return 1 + getTax();
    }
}

if (!function_exists('applyTax')) {
    function applyTax($value = 0, $isRounded = false)
    {
        $value = floatval($value);
        if ($isRounded) {
            return round($value * getBaseValueWithTax(), 2);
        }
        return $value * getBaseValueWithTax();
    }
}

if (!function_exists('getVatAmount')) {
    function getVatAmount($value = 0)
    {
        return ($value / getBaseValueWithTax()) * getTax();
    }
}

if (!function_exists('getDecimalValue')) {
    function getDecimalValue($value = 0)
    {
        return (float) preg_replace("/[^0-9.]/", "", $value);
    }
}

if (!function_exists('convertNumberStringsToDecimal')) {
    function convertNumberStringsToDecimal($numbers)
    {
        $numbers = !empty($numbers) ? $numbers : [];

        $numberStrings = [];

        foreach ($numbers as $key => $adjustQuantity) {
            $numberStrings[$key] = getDecimalValue($adjustQuantity);
        }

        return $numberStrings;
    }
}

if (!function_exists('companyDetails')) {
    function companyDetails($companyDetailKey)
    {
        $companyDetailKey = Str::upper($companyDetailKey);
        $companyDetail = CompanyDetail::where('type', CompanyDetailType::getValue($companyDetailKey))
            ->first();

        return object_get($companyDetail, 'content', null);
    }
}

if (!function_exists('companyPurchaseOrderDetails')) {
    function companyPurchaseOrderDetails($companyPurchaseOrderDetailKey)
    {
        $companyPurchaseOrderDetailKey = Str::upper($companyPurchaseOrderDetailKey);
        $companyPurchaseOrderDetail = CompanyDetail::where('type', PurchaseOrderDetailType::getValue($companyPurchaseOrderDetailKey))
            ->first();

        return object_get($companyPurchaseOrderDetail, 'content', null);
    }
}

if (!function_exists('companyReceiptDetails')) {
    function companyReceiptDetails($companyReceiptDetailKey)
    {
        $companyReceiptDetailKey = Str::upper($companyReceiptDetailKey);
        $companyReceiptDetail = CompanyDetail::where('type', ReceiptDetailType::getValue($companyReceiptDetailKey))
            ->first();

        return object_get($companyReceiptDetail, 'content', null);
    }
}

if (!function_exists('isValidDate')) {
    function isValidDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
};

if (!function_exists('filterByDate')) {
    function filterByDate($query, $columnName = 'receipt_date')
    {
        if (isValidDate(request()->start) && isValidDate(request()->end)) {
            $query->whereDate($columnName, '>=', request()->start)
                ->whereDate($columnName, '<=', request()->end);
        } else {
            $query->whereDate($columnName, Carbon::today());
        }

        return $query;
    }
}

if (!function_exists('filterBydueDateAt')) {
    function filterBydueDateAt($query, $columnName = 'due_date_at')
    {
        if (isValidDate(request()->start) && isValidDate(request()->end)) {
            $query->whereDate($columnName, '>=', request()->start)
                ->whereDate($columnName, '<=', request()->end);
        } else {
            $query->whereDate($columnName, Carbon::today());
        }

        return $query;
    }
}

if (!function_exists('filterByDateTime')) {
    function filterByDateTime(Builder $query, $columnName = 'receipt_date')
    {
        if (isValidDate(request()->start) && isValidDate(request()->end)) {
            $query->whereDate($columnName, '>=', request()->start)
                ->whereDate($columnName, '<=', request()->end);

            if (request()->start === request()->end) {
                $startTime = request()->startTime ? Carbon::createFromFormat('H:i A', urldecode(request()->startTime))->format('H:i')
                    : Carbon::createFromFormat('Y-m-d', request()->start)->startOfDay();
                $endTime = request()->endTime ? Carbon::createFromFormat('H:i A', urldecode(request()->endTime))->addSeconds(59)->format('H:i:s')
                    : Carbon::createFromFormat('Y-m-d', request()->end)->endOfDay();
                $query->whereTime($columnName, '>=', $startTime)
                    ->whereTime($columnName, '<=', $endTime);
            }
        } else {
            $startTime = request()->startTime ? Carbon::createFromFormat('H:i A', urldecode(request()->startTime))->format('H:i')
                : Carbon::today()->startOfDay();
            $endTime = request()->endTime ? Carbon::createFromFormat('H:i A', urldecode(request()->endTime))->addSeconds(59)
                : Carbon::today()->endOfDay();
            $query->whereDate($columnName, Carbon::today())
                ->whereTime($columnName, '>=', $startTime)
                ->whereTime($columnName, '<=', $endTime);
        }
        return $query;
    }
}

if (!function_exists('trimTrailingZeroes')) {
    function trimTrailingZeroes($nbr)
    {
        return strpos($nbr, '.') !== false ? rtrim(rtrim($nbr, '0'), '.') : $nbr;
    }
}

if (!function_exists('checkIfValidDate')) {
    function checkIfValidDate($date)
    {
        $tempDate = explode('-', $date);
        return checkdate(
            intval(Arr::get($tempDate, 1, 0)),
            intval(Arr::get($tempDate, 2, 0)),
            intval(Arr::get($tempDate, 0, 0))
        );
    }
}

if (!function_exists('getEloquentSqlWithBindings')) {
    function getEloquentSqlWithBindings($query)
    {
        return vsprintf(str_replace('?', '%s', $query->toSql()), collect($query->getBindings())->map(function ($binding) {
            $binding = addslashes($binding);
            return is_numeric($binding) ? $binding : "'{$binding}'";
        })->toArray());
    }
}

if (!function_exists('convertNumberToLetter')) {
    function convertNumberToLetter(int $number): string
    {
        $alpha = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
        $newName = '';
        do {
            $number--;
            $limit = floor($number / 26);
            $reminder = $number % 26;
            $newName = $alpha[$reminder] . $newName;
            $number = $limit;
        } while ($number > 0);
        return $newName;
    }
}

if (!function_exists('getCompanyDetail')) {
    function getCompanyDetail(string $companyDetail)
    {
        return CompanyDetail::select('content')
            ->where('type', $companyDetail)
            ->pluck('content')->first();
    }
}

if (!function_exists('convertNumberToWords')) {
    function convertNumberToWords($number)
    {
        $wholeNumber = strstr($number, '.') ? strstr($number, '.') : $number;
        $wholeNumberToWords = Terbilang::make($number);
        $decimalNumberToWords = Terbilang::make(substr(strrchr($number, '.'), 1));

        $wholeNumberToWords = str_replace(',', '', $wholeNumberToWords);

        if ((int) $number <= 1) {
            $wholeNumberToWords .= ' peso ';
        } else {
            $wholeNumberToWords .= ' pesos ';
        }

        if ($decimalNumberToWords) {
            $decimalAmount = (int) substr(strrchr($number, '.'), 1);
            $decimalNumberToWords = 'and ' . $decimalNumberToWords;
            $decimalNumberToWords .= $decimalAmount > 1 ? ' centavos ' : ' centavo ';
        }
        return ucwords($wholeNumberToWords . $decimalNumberToWords . 'only');
    }
}

if (!function_exists('getNameInitials')) {
    function getNameInitials($name)
    {
        $nameWithoutParentheses = preg_replace('/\([^)]*\)/', '', $name);

        $array = explode(' ', $nameWithoutParentheses);

        if (count($array) === 1) {
            return $array[0][0] ?? '';
        }

        $initials = '';

        if (count($array) > 0) {
            $initials .= $array[0][0] ?? ''; // First initial
            $lastWordIndex = count($array) - 1;
            $initials .= $array[$lastWordIndex][0] ?? ''; // Last initial
        }

        return $initials;
    }
}

if (!function_exists('formattedNumber')) {
    function formattedNumber($value, $decimal = 2)
    {
        $number = $value;
        $formattedNumber = ($number == intval($number)) ? number_format($number, 0) : number_format($number, $decimal);
        return $formattedNumber;
    }
}

if (!function_exists('checkIfExisting')) {
    function checkIfExisting()
    {
        $subscriptionPayment = SubscriptionPayment::whereMonth('due_date', Carbon::now()->month)
            ->whereYear('due_date', Carbon::now()->year)
            ->first();

        return $subscriptionPayment ? true : false;
    }
}
