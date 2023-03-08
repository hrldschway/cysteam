<?php

namespace App\Http\Livewire\Reports;

use App\Enums\CartItemState;
use App\Enums\CartState;
use App\Models\Salesperson;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SalesBySalesperson extends Component
{
    public $search;
    public $filter;
    public $startDateRange;
    public $endDateRange;

    public function mount($startDateRange, $endDateRange, $filter)
    {
        $this->startDateRange = $startDateRange ? $startDateRange : null;
        $this->endDateRange = $endDateRange ? $endDateRange : null;
        $this->filter = $filter ? $filter : null;
    }

    public function updatedStartDateRange($value)
    {
        dd($value);
    }

    public function getTotalSalespersons()
    {
        $totalSalespersons = DB::table('salespersons')
        ->join('carts', 'salespersons.id', '=', 'carts.salesperson_id')
        ->select('salespersons.created_at', DB::raw(
            'sum(carts.vatable_sales) as carts_vatable_sales,
            sum(carts.vat_amount) as carts_vat_amount,
            sum(carts.gross_profit) as carts_gross_profit,
            sum(carts.cost_of_sales) as carts_cost_of_sales,
            sum(carts.total_sales) as carts_total_sales,
            count(distinct(salesperson_id)) as salespersonsCount'
            ))->where('carts.state', CartState::COMPLETED)
            ->groupBy('created_at');

        $totalSalespersons = filterByDate($totalSalespersons, 'carts.receipt_date')->first();

        return $totalSalespersons;
    }

    public function getSalespersons()
    {
        $salespersons = DB::table('salespersons')
            ->join('carts', 'salespersons.id', '=', 'carts.salesperson_id')
            ->join('cart_items', 'carts.id', '=', 'cart_items.cart_id')
                ->select('salespersons.id', DB::raw(
                    'sum(carts.vatable_sales) as carts_vatable_sales,
                    sum(carts.vat_amount) as carts_vat_amount,
                    sum(carts.gross_profit) as carts_gross_profit,
                    sum(carts.cost_of_sales) as carts_cost_of_sales,
                    sum(carts.total_sales) as carts_total_sales,
                    count(distinct(salesperson_id)) as salespersonsCount'
                    ))->where('cart_items.state', CartItemState::COMPLETED)
                    ->groupBy('id');

        $salespersons = filterByDate($salespersons, 'carts.receipt_date');

        return $salespersons;
    }

    public function render()
    {
        $totalSalespersons = $this->getTotalSalespersons();
        
        $salespersons = $this->getSalespersons()->get();

        $topSalespersons = $this->getSalespersons()
            ->orderByDesc('carts_total_sales')->take(5)->get();

        return view('livewire.reports.sales-by-salesperson', compact('salespersons', 'totalSalespersons', 'topSalespersons'));
    }
}
