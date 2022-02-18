<?php

namespace App\Models\Presenters;

use App\Enums\DeviceState;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use Illuminate\Support\Carbon;

trait UserPresenter
{
    public function scopeSearchUsers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('email', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function scopeFilterByDate($query)
    {
        switch (request()->filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    public function getTotalSalesAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
            case "range":
                $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('total_sales');
                break;
            default:
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
        }

        return $total;
    }

    public function getVatableSalesAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
            case "range":
                $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vatable_sales');
                break;
            default:
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
        }

        return $total;
    }

    public function getVatAmountAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
            case "range":
                $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vat_amount');
                break;
            default:
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
        }

        return $total;
    }

    public function getGrossProfitAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
            case "range":
                $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }

    public function getCostOfSalesAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
            case "range":
                $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
        }

        return $total;
    }

    public function getSalespersonTotalSalesAttribute()
    {
        $total = 0;
        switch (request()->filter) {
            case "today":
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('total_sales');
                break;
            case "range":
                $total = $this->sales()->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end)->sum('total_sales');
                break;
            default:
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('total_sales');
                break;
        }

        return $total;
    }

    public function getSalespersonVatableSalesAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('vatable_sales');
                break;
            case "range":
                $total = $this->sales()->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end)->sum('vatable_sales');
                break;
            default:
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('vatable_sales');
                break;
        }

        return $total;
    }

    public function getSalespersonVatAmountAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('vat_amount');
                break;
            case "range":
                $total = $this->sales()->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end)->sum('vat_amount');
                break;
            default:
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('vat_amount');
                break;
        }

        return $total;
    }

    public function getSalespersonGrossProfitAttribute()
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('gross_profit');
                break;
            case "range":
                $total = $this->sales()->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }

    public function getSalespersonCostOfSalesAttribute()
    {
        $total = 0;
        switch (request()->filter) {
            case "today":
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('cost_of_sales');
                break;
            case "range":
                $total = $this->sales()->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                $total = $this->sales()->whereDate('receipt_date', Carbon::now())->sum('cost_of_sales');
                break;
        }

        return $total;
    }

    public function getActiveUserDeviceAttribute()
    {
        return $this->userDevices()->where('state', DeviceState::ACTIVE)->first();
    }

    public function getActiveAccessTokenAttribute()
    {
        return $this->accessTokens()->where('revoked', false)
            ->orderByDesc('created_at')->first();
    }
}
