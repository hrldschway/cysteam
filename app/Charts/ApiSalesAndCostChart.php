<?php

declare(strict_types=1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Receipt;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class ApiSalesAndCostChart extends BaseChart
{
    /**
     * Determines the chart name to be used on the
     * route. If null, the name will be a snake_case
     * version of the class name.
     */
    public ?string $name = 'api-sales-and-cost';

    /**
     * Determines the middlewares that will be applied
     * to the chart endpoint.
     */
    public ?array $middlewares = ['auth:api'];

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $carts = Cart::query();

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $data1 = [];
        $data2 = [];

        if ($request->start == $request->end) {
            $carts = filterByDate($carts);
            $carts = $carts->where('state', CartState::COMPLETED)->get()
                ->groupBy(function ($date) {
                    return Carbon::parse($date->receipt_date)->format('H');
                });

            $labels = [
                '12:00 AM', '01:00 AM', '02:00 AM', '03:00 AM', '04:00 AM', '05:00 AM',
                '06:00 AM', '07:00 AM', '08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM',
                '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM',
                '06:00 PM', '07:00 PM', '08:00 PM', '09:00 PM', '10:00 PM', '11:00 PM'
            ];

            $data1 = [
                isset($carts['00']) ? $carts['00']->sum('total_sales') : 0,
                isset($carts['01']) ? $carts['01']->sum('total_sales') : 0,
                isset($carts['02']) ? $carts['02']->sum('total_sales') : 0,
                isset($carts['03']) ? $carts['03']->sum('total_sales') : 0,
                isset($carts['04']) ? $carts['04']->sum('total_sales') : 0,
                isset($carts['05']) ? $carts['05']->sum('total_sales') : 0,
                isset($carts['06']) ? $carts['06']->sum('total_sales') : 0,
                isset($carts['07']) ? $carts['07']->sum('total_sales') : 0,
                isset($carts['08']) ? $carts['08']->sum('total_sales') : 0,
                isset($carts['09']) ? $carts['09']->sum('total_sales') : 0,
                isset($carts['10']) ? $carts['10']->sum('total_sales') : 0,
                isset($carts['11']) ? $carts['11']->sum('total_sales') : 0,
                isset($carts['12']) ? $carts['12']->sum('total_sales') : 0,
                isset($carts['13']) ? $carts['13']->sum('total_sales') : 0,
                isset($carts['14']) ? $carts['14']->sum('total_sales') : 0,
                isset($carts['15']) ? $carts['15']->sum('total_sales') : 0,
                isset($carts['16']) ? $carts['16']->sum('total_sales') : 0,
                isset($carts['17']) ? $carts['17']->sum('total_sales') : 0,
                isset($carts['18']) ? $carts['18']->sum('total_sales') : 0,
                isset($carts['19']) ? $carts['19']->sum('total_sales') : 0,
                isset($carts['20']) ? $carts['20']->sum('total_sales') : 0,
                isset($carts['21']) ? $carts['21']->sum('total_sales') : 0,
                isset($carts['22']) ? $carts['22']->sum('total_sales') : 0,
                isset($carts['23']) ? $carts['23']->sum('total_sales') : 0,
            ];

            $data2 = [
                isset($carts['00']) ? $carts['00']->sum('cost_of_sales') : 0,
                isset($carts['01']) ? $carts['01']->sum('cost_of_sales') : 0,
                isset($carts['02']) ? $carts['02']->sum('cost_of_sales') : 0,
                isset($carts['03']) ? $carts['03']->sum('cost_of_sales') : 0,
                isset($carts['04']) ? $carts['04']->sum('cost_of_sales') : 0,
                isset($carts['05']) ? $carts['05']->sum('cost_of_sales') : 0,
                isset($carts['06']) ? $carts['06']->sum('cost_of_sales') : 0,
                isset($carts['07']) ? $carts['07']->sum('cost_of_sales') : 0,
                isset($carts['08']) ? $carts['08']->sum('cost_of_sales') : 0,
                isset($carts['09']) ? $carts['09']->sum('cost_of_sales') : 0,
                isset($carts['10']) ? $carts['10']->sum('cost_of_sales') : 0,
                isset($carts['11']) ? $carts['11']->sum('cost_of_sales') : 0,
                isset($carts['12']) ? $carts['12']->sum('cost_of_sales') : 0,
                isset($carts['13']) ? $carts['13']->sum('cost_of_sales') : 0,
                isset($carts['14']) ? $carts['14']->sum('cost_of_sales') : 0,
                isset($carts['15']) ? $carts['15']->sum('cost_of_sales') : 0,
                isset($carts['16']) ? $carts['16']->sum('cost_of_sales') : 0,
                isset($carts['17']) ? $carts['17']->sum('cost_of_sales') : 0,
                isset($carts['18']) ? $carts['18']->sum('cost_of_sales') : 0,
                isset($carts['19']) ? $carts['19']->sum('cost_of_sales') : 0,
                isset($carts['20']) ? $carts['20']->sum('cost_of_sales') : 0,
                isset($carts['21']) ? $carts['21']->sum('cost_of_sales') : 0,
                isset($carts['22']) ? $carts['22']->sum('cost_of_sales') : 0,
                isset($carts['23']) ? $carts['23']->sum('cost_of_sales') : 0,
            ];

            return Chartisan::build()
                ->labels($labels)
                ->dataset('Gross Sales', $data1)
                ->dataset('Cost of Sales', $data2);
        }

        $carts = filterByDate($carts)->where('state', CartState::COMPLETED)
            ->get()->groupBy(function ($date) {
                return Carbon::parse($date->receipt_date)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($carts[$label]) && $carts[$label]) {
                $data1[] = money($carts[$label]->sum('total_sales') ?? 0, 'PHP');
                $data2[] = money($carts[$label]->sum('cost_of_sales') ?? 0, 'PHP');
            } else {
                $data1[] = money(0, 'PHP');
                $data2[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Gross Sales', $data1)
            ->dataset('Cost of Sales', $data2);
    }
}
