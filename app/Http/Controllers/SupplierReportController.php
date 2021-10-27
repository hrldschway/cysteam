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
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class SupplierReportController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('supplier_reports_access'), 403);

        $totalCartItems = ReceiptItem::selectRaw(
            "sum(total_amount) as total_amount, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(discount) as item_discount,
                sum(gross_profit) as gross_profit"
            )->whereHas('item', function ($query) use ($request) {
                $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%')
                    ->whereHas('supplierItems', function ($query) {
                        $query->whereHas('supplier', function ($query) {
                            $query->whereHas('user', function ($query) {
                                $query->where('id', Auth::user()->id);
                            });
                        });
                    });
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            });

        $totalCartItems = filterByDate($totalCartItems)->first();

        $cartItems = ReceiptItem::with('item')
            ->select('item_id')
            ->selectRaw("sum(size_quantity * quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                sum(discount) as item_discount,
                sum(total_amount) as total_amount,
                avg(price) as price")
            ->whereHas('item', function ($query) use ($request) {
                $query->where('items.name', 'LIKE', '%' . $request->searchItem . '%')
                    ->whereHas('supplierItems', function ($query) {
                        $query->whereHas('supplier', function ($query) {
                            $query->whereHas('user', function ($query) {
                                $query->where('id', Auth::user()->id);
                            });
                        });
                    });
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            });

        $cartItems = filterByDate($cartItems, 'created_at')
            ->groupBy('item_id')->orderByDesc('quantity')->paginate();

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchItem' => $request->searchItem
        ]);

        $start = now();
        $end = now();

        if (!$request->start && !$request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $customers = Customer::selectRaw('customers.id, customers.company, 
                customers.personnel_name, customers.extension_name, 
                sum(receipt_items.total_amount) as total_sales')
            ->join('receipts', function ($query) {
                $query->on('receipts.customer_id', '=', 'customers.id')
                    ->where('is_first_receipt', true);
            })->join('receipt_items', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'receipt_items.item_id')
            ->join('suppliers', 'suppliers.id' , '=', 'supplier_items.supplier_id')
            ->join('users', 'users.id', '=', 'suppliers.user_id')
            ->where('users.id', Auth::user()->id)
            ->whereDate('receipts.created_at', '>=', $startDate)
            ->whereDate('receipts.created_at', '<=', $endDate)
            ->where(function ($query) use ($request) {
                $query->where('personnel_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('extension_name', 'LIKE', '%' . $request->search . '%');
            })->groupBy('customers.id', 'customers.company', 'customers.personnel_name', 'customers.extension_name')
            ->orderBy('customers.company')
            ->paginate(15, ['*'], 'customer_page');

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
}
