<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemSalesCollection;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use Illuminate\Support\Facades\DB;

/**
 * @group Reports
 * 
 * APIs for ItemSales.
 */
class ApiReportController extends Controller
{
    public function salesAndCostAmount(Request $request)
    {
        $carts = DB::table('carts')
            ->where('state', CartState::COMPLETED)
            ->selectRaw('SUM(total_sales) AS total_sales');
        $costOfSales = 0;
        if (filter_var($request->use_cost_of_sales, FILTER_VALIDATE_BOOLEAN)) {
            $carts = $carts->selectRaw('SUM(cost_of_sales) AS cost_of_sales');
        } else {
            $costOfSales = DB::table('expenses')
                ->selectRaw('SUM(amount) AS cost_of_sales');
            if (checkIfValidDate($request->start) && checkIfValidDate($request->end)) {
                $costOfSales = $costOfSales->whereDate('receipt_date', '>=', $request->start)
                    ->whereDate('receipt_date', '<=', $request->end);
            }
            $costOfSales = $costOfSales->pluck('cost_of_sales')->first();
        }
        if (checkIfValidDate($request->start) && checkIfValidDate($request->end)) {
            $carts = $carts->whereDate('receipt_date', '>=', $request->start)
                ->whereDate('receipt_date', '<=', $request->end);
        }
        $carts = $carts->first();

        return response()->json([
            'total_sales' => (float) object_get($carts, 'total_sales'),
            'cost_of_sales' => (float) object_get($carts, 'cost_of_sales', $costOfSales),
            'net_profit' => (float) bcsub(
                (float) object_get($carts, 'total_sales'),
                (float) object_get($carts, 'cost_of_sales', $costOfSales),
                2
            )
        ]);
    }

    public function salesAndCost(Request $request)
    {
        $carts = Cart::query();

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $data1 = [];
        $data2 = [];

        if ($startDate == $endDate) {
            $carts = filterByDate($carts);
            $carts = $carts->get()
                ->groupBy(function ($date) {
                    return Carbon::parse($date->created_at)->format('H');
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

        $carts = filterByDate($carts)->get()->groupBy(function ($date) {
            return Carbon::parse($date->created_at)->format('M d');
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

    /**
     * Item Sales List
     * 
     * Get the list of Item Sales.
     * 
     * @response 401 scenario="Unathorized" {"message": "Unauthenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results": {"data": [{"item": {"id": 254,"name": "Fresh - O Orange 10's x 200ml" },
     *"total_sales": "729976.48"},{"item": {"id": 256,"name": "Fresh - O Pineapple 10's x 200ml"},"total_sales": "435589.34"},
     *{"item": {"id": 321, "name": "BUY 3 GET 1 CHOCOVRON 60G FREE CHOCOVRON 80G"},"total_sales": "407790.00"},
     * "path":"https:\/\/business.sprintydigital.com\/api\/reports/itemSales","first_page_url":"https:\/\/business.sprintydigital.com\/api\/reports/itemSales?page=1",
     * "last_page_url":"http:\/\/business.sprintydigital.com\/api\/reports/itemSales?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function itemSales(Request $request)
    {
        try {
            if ($request) {
                $items = CartItem::with('item')
                    ->select('item_id as item_id')
                    ->selectRaw("sum(total_amount) as total_amount")
                    ->whereHas('item', function ($query) use ($request) {
                        $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%');
                    })->groupBy('item_id');
            }

            $items = $items->orderByDesc('total_amount')->paginate(5);

            return response()->json(['results' => new ItemSalesCollection($items)]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
