<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Salesperson;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class SalesBySalesperson extends BaseChart
{
    /**
     * Determines the chart name to be used on the
     * route. If null, the name will be a snake_case
     * version of the class name.
     */
    public ?string $name = 'sales_by_salesperson';

    /**
     * Determines the middlewares that will be applied
     * to the chart endpoint.
     */
    public ?array $middlewares = ['auth'];
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */

    public function handler(Request $request): Chartisan
    {
        // dd($request->salesperson);

        // $salesperson = Salesperson::find($request->salespersonId);

        // $salesperson = Salesperson::findOrFail($request->salesperson->id);
        // if ($request->salespersonId) {
        //     $salesperson = Salesperson::findOrFail($request->salesperson->id);
        // }

        $carts = Cart::query();

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $grossSales = [];
        if ($request->start == $request->end) {
            $requestedStartTime = $request->startTime ? urldecode($request->startTime) : $startDate->startOfDay()->format('h:i A');
            $requestedEndTime = $request->endTime ? urldecode($request->endTime) : $startDate->endOfDay()->format('h:i A');
            $startTime = $startDate->format('Y-m-d') . ' ' . $requestedStartTime;
            $endTime = $startDate->format('Y-m-d') . ' ' . $requestedEndTime;
            $begin = Carbon::parse($startTime);
            $end = Carbon::parse($endTime)->addHour();

            $totalHours = $begin->diffInHours($end);

            $labels = [];
            if ($totalHours > 6) {
                foreach ($begin->range($end, 1, 'hour') as $hour) {
                    $labels[] = $hour->format('h:i A');
                    $begin->addHour();
                }
            } else {
                foreach ($begin->range($end, 30, 'minutes') as $hour) {
                    $labels[] = $hour->format('h:i A');
                    $begin->addMinutes(30);
                }
            }

            $carts = filterByDateTime($carts, 'receipt_date');
            $carts = $carts->where('state', CartState::COMPLETED)->where('salesperson_id', $request->salesperson)
                ->get()
                ->groupBy(function ($date) use ($totalHours) {
                    if ($totalHours > 6) return Carbon::parse($date->receipt_date)->format('H');
                    return Carbon::parse($date->receipt_date)->roundMinutes(30)->format('h:i A');
                });

                foreach ($labels as $label) {
                    $currentHour = $totalHours > 6 ? Carbon::parse($label)->format('H')
                        : Carbon::createFromFormat('h:i A', $label)->format('h:i A');
                    $grossSales[] = isset($carts[$currentHour]) ? $carts[$currentHour]->sum('total_sales') : 0;
                }
    
                return Chartisan::build()
                    ->labels($labels)
                    ->dataset('Gross Sales', $grossSales);
        }

        $carts = filterByDateTime($carts, 'receipt_date')->where('state', CartState::COMPLETED)->where('salesperson_id', $request->salesperson)
            ->get()->groupBy(function ($date) {
                return Carbon::parse($date->receipt_date)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($carts[$label]) && $carts[$label]) {
                $grossSales[] = money($carts[$label]->sum('total_sales') ?? 0, 'PHP');
            } else {
                $grossSales[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Gross Sales', $grossSales);
    }
}