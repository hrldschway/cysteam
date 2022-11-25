<?php

declare(strict_types=1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CollectionPerformance;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class CollectionPerformanceDailyChart extends BaseChart
{
	 /**
     * Determines the chart name to be used on the
     * route. If null, the name will be a snake_case
     * version of the class name.
     */
    public ?string $name = 'collection_performance_daily';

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

		$collections = CollectionPerformance::orderBy('id', 'asc')->take(30)->get();
		$labels = [];
		$dataSetPastDue = [];
		$dataSetDue = [];
		$dataSetPayment = [];
		$extra = [];

		foreach($collections as $collection) {
			$labels[] = $collection['date']->format('d/m/Y');
			$dataSetPastDue[] = $collection['past_due'];
			$dataSetDue[] = $collection['due'];
			$dataSetPayment[] = $collection['payment'];
			$dataSetDueInSevenDays[] = $collection['due_in_seven_days'];
			$extra[] = $collection['id'];
		}

        return Chartisan::build()
            ->labels($labels)
			->extra($extra)
            ->dataset('Past Due', $dataSetPastDue)
			->dataset('Due', $dataSetDue)
			->dataset('Payment', $dataSetPayment)
			->dataset('Due in 7 days', $dataSetDueInSevenDays);
    }
}
