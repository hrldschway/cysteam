<?php

namespace App\Http\Controllers;

// use Gate;
use App\Exports\CustomerSalesReportExport;
use App\Exports\SupplierAreaExport;
use App\Exports\SupplierChannelExport;
use App\Exports\SupplierReportExport;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ReceiptItem;
use App\Traits\SupplierReportTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class SupplierReportController extends Controller
{
    use SupplierReportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_access'), 403);

        $totalCartItems = $this->totalCartItems($request, Auth::user()->id);

        $cartItems = $this->cartItems($request, Auth::user()->id);

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchItem' => $request->searchItem
        ]);

        $customers = $this->customers($request, Auth::user()->id);

        $customers->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end
        ]);
            
        return view('supplier_report.index', compact('totalCartItems', 'cartItems', 'customers'));
    }

    public function salesByItemDetails(Request $request, Item $item)
    {
        abort_if(Gate::denies('supplier_reports_show'), 403);

        $receiptItems = ReceiptItem::with('item', 'receipt', 'receipt.customer')
            ->select('receipt_items.*')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->join('customers', 'customers.id', '=', 'receipts.customer_id')
            ->where('receipt_items.item_id', $item->id)
            ->when($request->searchQuery, function ($query) use ($request) {
                $query->where('quantity', $request->searchQuery)
                    ->orWhere('receipts.reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('customers.company', 'LIKE', '%' . $request->searchQuery . '%');
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            });

        $receiptItems = filterByDate($receiptItems, 'receipt_items.created_at')
            ->orderByDesc('receipt_items.quantity')->paginate();

        $receiptItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchQuery' => $request->searchQuery
        ]);

        return view('supplier_report.sales_by_item_details', compact('receiptItems', 'item'));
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

    public function customerSalesDetails(Request $request, Item $item)
    {
        // abort_if(Gate::denies('supplier_reports_show'), 403);

        $items = DB::table('items')
            ->selectRaw('items.id,
                items.name,
                SUM(cart_items.quantity) as total_quantity,
                cart_items.price,
                SUM(cart_items.discount) as total_discount,
                SUM(cart_items.total_amount) as total_gross_sales')
            ->join('cart_items', 'cart_items.item_id', '=', 'items.id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('customers.id', 'customer_id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                ->where('supplier_items.supplier_id', 'supplier_id')
                ->groupBy('cart_items.price',
                    'items.id', 
                    'items.name',
                );
            $items = filterByDate($items, 'carts.receipt_date')
            ->orderBy('items.name')->paginate();

            $items->appends([
                'filter' => $request->filter, 'start' => $request->start,
                'end' => $request->end, 'searchQuery' => $request->searchQuery
            ]);

            dd($items);

        return view('supplier_report.customer_sales_details', compact('items', 'item'));
    }

}
