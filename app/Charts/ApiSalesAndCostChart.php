<?php

declare(strict_types = 1);

namespace App\Charts;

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
        $receipts = Receipt::where('is_first_receipt', true);

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $data1 = [];
        $data2 = [];

        if($request->start == $request->end) {
            $receipts = filterByDate($receipts);
            $receipts = $receipts->get()
                ->groupBy(function($date) {
                    return Carbon::parse($date->created_at)->format('H');
                });

            $labels = ['12:00 AM', '01:00 AM', '02:00 AM', '03:00 AM', '04:00 AM', '05:00 AM',
                    '06:00 AM', '07:00 AM', '08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM',
                    '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM',
                    '06:00 PM', '07:00 PM', '08:00 PM', '09:00 PM', '10:00 PM', '11:00 PM'];

            $data1 = [
                isset($receipts['00']) ? $receipts['00']->sum('total_sales') : 0,
                isset($receipts['01']) ? $receipts['01']->sum('total_sales') : 0,
                isset($receipts['02']) ? $receipts['02']->sum('total_sales') : 0,
                isset($receipts['03']) ? $receipts['03']->sum('total_sales') : 0,
                isset($receipts['04']) ? $receipts['04']->sum('total_sales') : 0,
                isset($receipts['05']) ? $receipts['05']->sum('total_sales') : 0,
                isset($receipts['06']) ? $receipts['06']->sum('total_sales') : 0,
                isset($receipts['07']) ? $receipts['07']->sum('total_sales') : 0,
                isset($receipts['08']) ? $receipts['08']->sum('total_sales') : 0,
                isset($receipts['09']) ? $receipts['09']->sum('total_sales') : 0,
                isset($receipts['10']) ? $receipts['10']->sum('total_sales') : 0,
                isset($receipts['11']) ? $receipts['11']->sum('total_sales') : 0,
                isset($receipts['12']) ? $receipts['12']->sum('total_sales') : 0,
                isset($receipts['13']) ? $receipts['13']->sum('total_sales') : 0,
                isset($receipts['14']) ? $receipts['14']->sum('total_sales') : 0,
                isset($receipts['15']) ? $receipts['15']->sum('total_sales') : 0,
                isset($receipts['16']) ? $receipts['16']->sum('total_sales') : 0,
                isset($receipts['17']) ? $receipts['17']->sum('total_sales') : 0,
                isset($receipts['18']) ? $receipts['18']->sum('total_sales') : 0,
                isset($receipts['19']) ? $receipts['19']->sum('total_sales') : 0,
                isset($receipts['20']) ? $receipts['20']->sum('total_sales') : 0,
                isset($receipts['21']) ? $receipts['21']->sum('total_sales') : 0,
                isset($receipts['22']) ? $receipts['22']->sum('total_sales') : 0,
                isset($receipts['23']) ? $receipts['23']->sum('total_sales') : 0,
            ];

            $data2 = [
                isset($receipts['00']) ? $receipts['00']->sum('cost_of_sales') : 0,
                isset($receipts['01']) ? $receipts['01']->sum('cost_of_sales') : 0,
                isset($receipts['02']) ? $receipts['02']->sum('cost_of_sales') : 0,
                isset($receipts['03']) ? $receipts['03']->sum('cost_of_sales') : 0,
                isset($receipts['04']) ? $receipts['04']->sum('cost_of_sales') : 0,
                isset($receipts['05']) ? $receipts['05']->sum('cost_of_sales') : 0,
                isset($receipts['06']) ? $receipts['06']->sum('cost_of_sales') : 0,
                isset($receipts['07']) ? $receipts['07']->sum('cost_of_sales') : 0,
                isset($receipts['08']) ? $receipts['08']->sum('cost_of_sales') : 0,
                isset($receipts['09']) ? $receipts['09']->sum('cost_of_sales') : 0,
                isset($receipts['10']) ? $receipts['10']->sum('cost_of_sales') : 0,
                isset($receipts['11']) ? $receipts['11']->sum('cost_of_sales') : 0,
                isset($receipts['12']) ? $receipts['12']->sum('cost_of_sales') : 0,
                isset($receipts['13']) ? $receipts['13']->sum('cost_of_sales') : 0,
                isset($receipts['14']) ? $receipts['14']->sum('cost_of_sales') : 0,
                isset($receipts['15']) ? $receipts['15']->sum('cost_of_sales') : 0,
                isset($receipts['16']) ? $receipts['16']->sum('cost_of_sales') : 0,
                isset($receipts['17']) ? $receipts['17']->sum('cost_of_sales') : 0,
                isset($receipts['18']) ? $receipts['18']->sum('cost_of_sales') : 0,
                isset($receipts['19']) ? $receipts['19']->sum('cost_of_sales') : 0,
                isset($receipts['20']) ? $receipts['20']->sum('cost_of_sales') : 0,
                isset($receipts['21']) ? $receipts['21']->sum('cost_of_sales') : 0,
                isset($receipts['22']) ? $receipts['22']->sum('cost_of_sales') : 0,
                isset($receipts['23']) ? $receipts['23']->sum('cost_of_sales') : 0,
            ];
            
            return Chartisan::build()
                ->labels($labels)
                ->dataset('Gross Sales', $data1)
                ->dataset('Cost of Sales', $data2);
        }

        $receipts = filterByDate($receipts)->get()->groupBy(function($date) {
            return Carbon::parse($date->created_at)->format('M d');
        });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($receipts[$label]) && $receipts[$label]) {
                $data1[] = money($receipts[$label]->sum('total_sales') ?? 0, 'PHP');
                $data2[] = money($receipts[$label]->sum('cost_of_sales') ?? 0, 'PHP');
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