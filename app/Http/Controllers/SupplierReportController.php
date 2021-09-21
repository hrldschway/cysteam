<?php

namespace App\Http\Controllers;

use App\Exports\SupplierReportExport;
use App\Models\CartItem;
use App\Models\ReceiptItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierReportController extends Controller
{
    public function index(Request $request)
    {
        $totalCartItems = ReceiptItem::selectRaw("
                sum(total_amount) + sum(discount) as total_amount, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(discount) as item_discount,
                sum(gross_profit) as gross_profit"
                )
                ->whereHas('item', function ($query) use($request) {
                    $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%')
                    ->whereHas('supplierItems', function ($query) {
                        $query->whereHas('supplier', function ($query) {
                            $query->whereHas('user', function ($query) {
                                $query->where('id', Auth::user()->id);
                            });
                        });
                    });
                });
        
        $totalCartItems = filterByDate($totalCartItems)->first();

        $cartItems = ReceiptItem::with('item')
            ->select('item_id as item_id')
            ->selectRaw("sum(size_quantity * quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                sum(discount) as item_discount,
                avg(price) as price")
                ->whereHas('item', function ($query) use($request) {
                $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%')
                ->whereHas('supplierItems', function ($query) {
                    $query->whereHas('supplier', function ($query) {
                        $query->whereHas('user', function ($query) {
                            $query->where('id', Auth::user()->id);
                        });
                    });
                });
            });

        $cartItems = filterByDate($cartItems, 'created_at')
        ->groupBy('item_id')->orderByDesc('quantity')->paginate();

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchQuery' => $request->searchQuery
        ]);

        return view('supplier_report.index', compact('totalCartItems', 'cartItems'));
    }

    public function export(Request $request)
    {
        return new SupplierReportExport($request);
    }
}
