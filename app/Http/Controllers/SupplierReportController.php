<?php

namespace App\Http\Controllers;

use App\Exports\CustomerSalesReportExport;
use App\Exports\SupplierAreaExport;
use App\Exports\SupplierChannelExport;
use App\Exports\SupplierReportExport;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Item;
use App\Traits\SupplierReportTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class SupplierReportController extends Controller
{
    use SupplierReportTrait;

    public function getSuppplierId()
    {
        $supplierId = DB::table('supplier_user')
            ->select('supplier_id')
            ->where('user_id', auth()->user()->id)
            ->pluck('supplier_id')
            ->first();

        if (!$supplierId) {
            return redirect()->route('logout');
        }

        return $supplierId;
    }

    public function index(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        abort_if(Gate::denies('supplier_reports_access'), 403);

        $totalCartItems = $this->totalCartItems($request, Auth::user()->id);

        $cartItems = $this->cartItems($request, Auth::user()->id);

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchItem' => $request->searchItem
        ]);

        $customers = $this->topCustomers($request, Auth::user()->id,)
            ->orderByDesc('total_sales')
            ->take(10)->get();
        $customers->map(function ($customer, $index) {
            $customer->number = $index + 1;
            return $customer;
        });

        $categories = $this->getSalesByCategory($request->start, $request->end, $supplierId)
            ->take(10)->get();
        $categories->map(function ($category, $index) {
            $category->number = $index + 1;
            return $category;
        });

        $popularItems = $this->getSales($request->start, $request->end, $supplierId, 10, null, 'desc');
        $popularItems->map(function ($popularItem, $index) {
            $popularItem->number = $index + 1;
            return $popularItem;
        });

        $unpopularItems = $this->getSales($request->start, $request->end, $supplierId, 10, null, 'asc');
        $unpopularItems->map(function ($unpopularItem, $index) {
            $unpopularItem->number = $index + 1;
            return $unpopularItem;
        });

        return view('supplier_report.index', compact('totalCartItems', 'cartItems', 'customers', 'popularItems', 'unpopularItems', 'categories'));
    }

    public function salesByItemDetails(Request $request, Item $item)
    {
        abort_if(Gate::denies('supplier_reports_show'), 403);

        return view('supplier_report.sales_by_item_details', compact('item'));
    }

    public function export(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_export'), 403);

        return new SupplierReportExport($request);
    }

    public function exportCustomerSalesReport(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_customer_sales_exports'), 403);

        return new CustomerSalesReportExport($request);
    }

    public function exportSupplierChannel(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_supplier_channels_export'), 403);

        return new SupplierChannelExport($request);
    }

    public function exportSupplierArea(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_supplier_areas_export'), 403);

        return new SupplierAreaExport($request);
    }

    public function customerSalesDetails(Request $request, Customer $customer)
    {
        abort_if(Gate::denies('supplier_reports_show'), 403);

        $cartIds = Cart::select('id')->where('customer_id', $customer->id)->pluck('id');

        $items = CartItem::with('item:id,name')->select('id', 'item_id', 'price')
            ->selectRaw('(round(price * ?) - discount) as final_price', [getBaseValueWithTax()])
            ->selectRaw('SUM(discount) as total_discount')->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('((quantity * round(price * ?)) - discount) as total_sales', [getBaseValueWithTax()])
            ->whereIn('cart_id', $cartIds)->whereHas('cart', function ($query) {
                return filterByDate($query, 'carts.receipt_date');
            })->groupBy('id', 'item_id', 'price', 'quantity', 'discount')
            ->paginate();

        $items->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchQuery' => $request->searchQuery
        ]);

        return view('supplier_report.customer_sales_details', compact('customer', 'items'));
    }

    public function supplierInventory(Request $request)
    {
        $inventories  =  $this->inventory($request, Auth::user()->id);

        return view('supplier_report.supplier_inventory', compact('inventories'));
    }

    public function viewAllItems()
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.all_items', compact('supplierId'));
    }

    public function comparativeSalesPerItem()
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier.comparative_sales_per_items', compact('supplierId'));
    }

    public function itemPlacement(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        if (!$request->start && !$request->filter == 'range') {
            $now = Carbon::now();
            // Todo: get url from route
            return redirect("supplier-reports/item-placement?filter=range&start=" . $now->startOfMonth()->format('Y-m-d') . "&end=" . $now->endOfMonth()->format('Y-m-d'));
        }

        return view('supplier.item_placement', compact('supplierId'));
    }

    public function totalCustomersPlacement(Item $item)
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier.total_customers_placement', compact('supplierId', 'item'));
    }

    public function supplierInventoryWithdrawalItems(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        if (!$request->start && !$request->filter == 'range') {
            $now = Carbon::now();
            // Todo: get url from route
            return redirect("supplier-reports/inventory-withdrawal-items?filter=range&start=" . $now->startOfMonth()->format('Y-m-d') . "&end=" . $now->endOfMonth()->format('Y-m-d'));
        }

        return view('supplier_report.supplier_inventory_withdrawals', compact('supplierId'));
    }

    public function nationalKeyAccounts(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        $popularItems = $this->getWithdrawalItems(
            $request->start,
            $request->end,
            $supplierId,
            10,
            null,
            'desc'
        );

        $unpopularItems = $this->getWithdrawalItems(
            $request->start,
            $request->end,
            $supplierId,
            10,
            null,
            'asc'
        );

        $customers = $this->getCustomerSales(
            $request->start,
            $request->end,
            $supplierId,
            10,
            '',
            'desc'
        );

        $categories = $this->getCategorySales(
            $request->start,
            $request->end,
            $supplierId,
            10,
            '',
            'desc'
        );

        $municipalities = $this->getTotalAmountByMunicipality(
            $request->start,
            $request->end,
            $supplierId,
            10,
            '',
            'desc'
        );

        if (!$request->start && !$request->filter == 'range') {
            $now = Carbon::now();
            // Todo: get url from route
            return redirect("supplier-reports/national-key-accounts?filter=range&start=" . $now->startOfMonth()->format('Y-m-d') . "&end=" . $now->endOfMonth()->format('Y-m-d'));
        }

        return view('supplier_report.national_key_accounts',
            compact(
                'popularItems', 'unpopularItems', 
                'customers', 'categories',
                'municipalities'
            )
        );
    }

    public function nkaViewAllItems(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.nka_all_items', compact('supplierId'));
    }

    public function allCustomers()
    {
        return view('supplier_report.all_customers');
    }

    public function allCategories()
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.all_categories', compact('supplierId'));
    }

    public function salesByMonth()
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.year_to_date', compact('supplierId'));
    }
    
    public function salesByItem(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        if (!$request->start && !$request->filter=='range') {
			$now = Carbon::now();
			// Todo: get url from route
			return redirect("supplier-reports/sales-by-item?filter=range&start=".$now->startOfMonth()->format('Y-m-d')."&end=".$now->endOfMonth()->format('Y-m-d'));
		}

        return view('supplier_report.sales_by_item', compact('supplierId'));
    }

    public function inventoryWithdrawals(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        if (!$request->start && !$request->filter=='range') {
			$now = Carbon::now();
			// Todo: get url from route
			return redirect("supplier-reports/inventory-withdrawals?filter=range&start=".$now->startOfMonth()->format('Y-m-d')."&end=".$now->endOfMonth()->format('Y-m-d'));
		}

        return view('supplier_report.inventory_withdrawals', compact('supplierId'));
    }

    public function customerCategories(Request $request)
	{
        $query = CustomerCategory::query();

		$query->select('id')->selectRaw('category as text');

		if ($request->search) {
			$query->where('category', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);
        $items = collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}

    public function nkaViewAllCustomers(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.nka_all_customers', compact('supplierId'));
    }

    public function nkaViewAllCategories(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.nka_all_categories', compact('supplierId'));
    }

    public function nkaViewAllAreas(Request $request)
    {
        $supplierId = $this->getSuppplierId();

        return view('supplier_report.nka_all_areas', compact('supplierId'));
    }
}
