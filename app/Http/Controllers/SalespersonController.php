<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Exports\SalespersonReceivablesExport;
use App\Models\Item;
use App\Models\Salesperson;
use App\Models\SalespersonCustomerCategory;
use App\Models\Supplier;
use App\Traits\ItemSalesTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\SalespersonAnalysisTrait;
use Illuminate\Support\Facades\DB;

class SalespersonController extends Controller
{
    use ItemSalesTrait;
	use SalespersonAnalysisTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		$last4MonthsSales = $this->getLast4MonthsSales();

        return view('salesperson.index', compact('last4MonthsSales'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Salesperson $salesperson)
    {
        return view('salesperson.show', compact('salesperson'));
    }

    public function total(Request $request, Salesperson $salesperson)
    {
        // return the query builder so callers can chain aggregate methods like sum() or count()
        return DB::table('carts')
            ->where('state', '=', 'Completed')
            ->where('carts.salesperson_id', $salesperson->id)
            ->whereBetween('carts.receipt_date', [$request->start . ' 00:00:00', $request->end . ' 23:59:59']);
    }

    public function dashboard(Request $request, Salesperson $salesperson)
    {
        $popularItems = $this->popularAndUnpopularItems($request, $salesperson->id)->orderByDesc('quantity')->take(10)->get();
        $popularItems->map(function ($popularItem, $index) {
            $popularItem->number = $index + 1;
            return $popularItem;
        });

        $unpopularItems = $this->popularAndUnpopularItems($request, $salesperson->id)->orderBy('quantity')->take(10)->get();
        $unpopularItems->map(function ($unpopularItem, $index) {
            $unpopularItem->number = $index + 1;
            return $unpopularItem;
        });

        $currentMonth = Carbon::now()->startOfMonth()->format('Y-m');
        $lastMonth = Carbon::now()->startOfMonth()->subMonth()->format('Y-m');
        $last2Month  = Carbon::now()->startOfMonth()->subMonth(2)->format('Y-m');
        $last3Month  = Carbon::now()->startOfMonth()->subMonth(3)->format('Y-m');

        $sales = $this->getSalespersonSalesForLast4Months(
            $salesperson->id
        );

        $currentMonthSales = $sales[0]->current_month_sales ?? 0;
        $lastMonthSales = $sales[0]->last_month_sales ?? 0;
        $last2MonthsSales = $sales[0]->last_2_months_sales ?? 0;
        $last3MonthsSales = $sales[0]->last_3_months_sales ?? 0;

        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('salespersons.dashboard', [
                'salesperson' => $salesperson->id,
                'filter' => 'range',
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        $paymentTypes = DB::table('carts')
            ->select(DB::raw('SUM(total_sales) as total_sales, payment_type'))
            ->where('state', '=', 'Completed')
            ->where('carts.salesperson_id', $salesperson->id)
            ->whereBetween('carts.receipt_date', [$request->start, $request->end])
            ->groupBy('payment_type')
            ->get();

        // Total sales amount (sum of total_sales) for the selected range
        $totalSales = $this->total($request, $salesperson)->sum('total_sales');
        $totalTransactions = $this->total($request, $salesperson)->count();

        // Monthly transactions comparison for current and previous year
        $now = Carbon::now();
        $currentYear = $now->year;
        $previousYear = $now->copy()->subYear()->year;

        $months = collect(range(1, 12))->map(function ($m) {
            return str_pad($m, 2, '0', STR_PAD_LEFT);
        })->toArray();

        $currentYearMonthly = [];
        $previousYearMonthly = [];

        foreach ($months as $month) {
            $startCurrent = "$currentYear-$month-01";
            $endCurrent = date('Y-m-t', strtotime($startCurrent));

            $startPrevious = "$previousYear-$month-01";
            $endPrevious = date('Y-m-t', strtotime($startPrevious));

            $currentYearMonthly[] = (float) DB::table('carts')
                ->where('state', 'Completed')
                ->where('carts.salesperson_id', $salesperson->id)
                ->whereBetween('carts.receipt_date', [$startCurrent . ' 00:00:00', $endCurrent . ' 23:59:59'])
                ->sum('total_sales');

            $previousYearMonthly[] = (float) DB::table('carts')
                ->where('state', 'Completed')
                ->where('carts.salesperson_id', $salesperson->id)
                ->whereBetween('carts.receipt_date', [$startPrevious . ' 00:00:00', $endPrevious . ' 23:59:59'])
                ->sum('total_sales');
        }

        return view('salesperson.details.dashboard', 
            compact(
                'salesperson', 'popularItems', 
                'unpopularItems', 'currentMonth',
                'lastMonth', 'last2Month',
                'last3Month', 'currentMonthSales',
                'lastMonthSales', 'last2MonthsSales',
                'last3MonthsSales', 'paymentTypes', 
                'totalSales', 'totalTransactions',
                'currentYearMonthly', 'previousYearMonthly'
            ));
    }

    public function customers(Salesperson $salesperson)
    {
        return view('salesperson.details.customers', compact('salesperson'));
    }

    public function sales(Request $request, Salesperson $salesperson)
    { 
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('salespersons.sales', [
                'salesperson' => $salesperson->id,
                'filter' => 'range',
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('salesperson.details.sales', compact('salesperson'));
    }

    public function receivables(Request $request, Salesperson $salesperson)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('salespersons.receivables', [
                'salesperson' => $salesperson->id,
                'filter' => 'range',
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('salesperson.details.receivables', compact('salesperson'));
    }

    public function collections(Request $request, Salesperson $salesperson)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('salespersons.collections', [
                'salesperson' => $salesperson->id,
                'filter' => 'range',
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('salesperson.details.collections', compact('salesperson'));
    }

    public function salespersonItems(Salesperson $salesperson)
    {
        return view('salesperson.details.items', compact('salesperson'));
    }

    public function performance(Salesperson $salesperson)
    {
        return view('salesperson.details.performance', compact('salesperson'));
    }

    public function salespersonReceivablesExport(Request $request, Salesperson $salesperson)
    {
        return new SalespersonReceivablesExport($request, $salesperson);
    }

    public function itemsSalesComparison(Salesperson $salesperson)
    {
        return view('salesperson.analysis.items-sales-comparison', compact('salesperson'));
    }

    public function customersSalesComparison(Salesperson $salesperson)
    {
        return view('salesperson.analysis.customers-sales-comparison', compact('salesperson'));
    }

    public function suppliers(Request $request)
	{
        $suppliers = Supplier::where('is_principal', true);

		$suppliers->select('id')->selectRaw('name as text');

		if ($request->search) {
			$suppliers->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$suppliers = $suppliers->paginate(5);

        $items = $suppliers->items();
        if ($request->page == 1) {
            $items = collect($suppliers->items())->prepend(['id' => 'All', 'text' => 'All Suppliers', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $suppliers->hasMorePages(),
        ]);
	}

    public function viewAllItems(Salesperson $salesperson)
    {
        return view('salesperson.popular-unpopular-items', compact('salesperson'));
    }

    public function itemPlacement(Request $request, Salesperson $salesperson)
    { 
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('salespersons.itemPlacement', [
                'salesperson' => $salesperson->id,
                'filter' => 'range',
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('salesperson.analysis.item-placement', compact('salesperson'));
    }

    public function totalCustomersPlacement(Salesperson $salesperson, Item $item)
    {
        return view('salesperson.analysis.total-customers-placement', compact('salesperson', 'item'));
    }

    public function salespersonCustomerCategories()
    {
        return view('salesperson.customer-category.index');
    }

    public function items(Request $request)
	{
        $query = Item::where('item_type', ItemType::GOODS);

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function customerCategories(Request $request)
	{
        $query = SalespersonCustomerCategory::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}

    public function filterByCustomerCategories(Request $request)
	{
        $query = SalespersonCustomerCategory::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);
        $items = collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}

    public function otherSalespersons(Request $request, Salesperson $salesperson)
    {
        $salespersons = DB::table('salespersons')
                  ->join('users', 'salespersons.user_id', '=', 'users.id')
                  ->selectRaw("salespersons.*, CONCAT(users.name, ' (', salespersons.description, ')') as text")
                  ->where('salespersons.id', '!=', $salesperson->id);

        if ($request->search) {
            $salespersons->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            });
        }
        
        $salespersons = $salespersons->paginate(5);

        return response()->json([
            'results' => $salespersons->items(),
            'hasMorePages' => $salespersons->hasMorePages()
        ]);
    }

    public function commissions(Salesperson $salesperson)
    {
        return view('salesperson.details.commissions', compact('salesperson'));
    }

    public function settings(Salesperson $salesperson)
    {
        return view('salesperson.details.settings', compact('salesperson'));
    }
}
