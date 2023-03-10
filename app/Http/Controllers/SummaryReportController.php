<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Municipality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SummaryReportController extends Controller
{
    public function summaryReport(Request $request,User $user, Cart $cart)
    {
        $filter = $request->filter;

        //Items
        $totalCartItems = CartItem::whereHas('item')->where('state',  CartItemState::COMPLETED)->filterByDate($filter)->get();
        
        $totalGrossProfitItems = $totalCartItems->sum('gross_profit');

        //Salesperson
        $totalUsers = User::whereHas('sales', function ($query) use ($filter) {
            $query->filterByDate($filter)->where('carts.state', CartState::COMPLETED);
        })->get();

        $totalGrossProfit = $totalUsers->sum('salesperson_gross_profit');

        $users = Cart::selectRaw('users.id, users.name, SUM(carts.gross_profit) as gross_profit')
            ->leftJoin('salespersons', 'salespersons.id', '=', 'carts.salesperson_id')
            ->leftJoin('users', 'users.id', '=', 'salespersons.user_id')
            ->where('carts.state', CartState::COMPLETED)
            ->groupBy('users.id', 'users.name');
        
        $users = filterByDate($users, 'carts.receipt_date')->paginate(15);

        $users->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end, 
                        ]);

        //Supplier
        $suppliers = Supplier::where('is_principal', 1)->get() ;
        $suppliersTotalSales = 0;
        foreach ($suppliers as $supplier) {
            $itemIds = $supplier->supplierItems->pluck('item_id');
                        
            if ($filter == "range") {
                $cartItems = CartItem::whereIn('item_id', $itemIds)->whereDate('receipt_date', '>=' , $request->start)                            
                ->whereDate('receipt_date', '<=' , $request->end)->where('state',  CartItemState::COMPLETED)->get();
            } else {
                $cartItems = CartItem::whereIn('item_id', $itemIds)->whereDate('receipt_date', now())->where('state',  CartItemState::COMPLETED)->get();
            }
                    
            $totalSales = $cartItems->sum('gross_profit');
            $supplier['total_sales'] = $totalSales;
            $suppliersTotalSales += $totalSales;
        }
        

        //Receipt
        $carts = Cart::whereState(CartState::COMPLETED)->filterByDate($filter);
        $totalCarts = $carts;
        $totalCartsCount = $totalCarts->count();
        
        // <--customer category -->
        $customerCategories = Customer::select('id', 'customer_category_id')
            ->with('carts', function($query) use ($filter) {
                $query->select('id', 'customer_id', 'gross_profit')->filterByDate($filter);
            })->get()->groupBy('customer_category_id');

        $categories = collect();
        $channelsTotalSales = 0;

        foreach($customerCategories as $customerCategoryId => $customerCategory) {
            $selectedCustomerCategory = CustomerCategory::where('id', $customerCategoryId)->first();

            $totalSales = 0;
 
            foreach($customerCategory as $customer) {
                $totalSales += $customer->carts->where('state', CartState::COMPLETED)->sum('gross_profit');            
            }
            $channelsTotalSales += $totalSales;

            $categories->push([
                'id' => $customerCategoryId,
                'name' => object_get($selectedCustomerCategory, 'category', 'None'),
                'sales' => $totalSales,
            ]);
        }
        $sorted = $categories->sortByDesc('sales');
        $customerCategories = $sorted->values()->all();

        //Area
        $municipalities = Customer::select('id', 'municipality_id')
            ->with('carts', function($query) use ($filter){
                $query->select('id', 'customer_id', 'gross_profit')->filterByDate($filter);
            })->get()->groupBy('municipality_id');

        $areas = collect();
        $areasTotalSales = 0;

        foreach($municipalities as $municipalityId => $municipality){
            $selectedMunicipality = Municipality::where('id', $municipalityId)->first();

            $totalSales = 0;

            foreach($municipality as $customer) {
                $totalSales += $customer->carts->where('state', CartState::COMPLETED)->sum('gross_profit');
            }

            $areasTotalSales += $totalSales;

            $areas->push([
                'id' => $municipalityId,
                'name' => object_get($selectedMunicipality, 'name', 'None'),
                'sales' => $totalSales,
            ]);
        }
        $sorted = $areas->sortByDesc('sales');
        $municipalities = $sorted->values()->all();

        return view('reports.summary_report.summary_report', compact('filter', 
            'totalGrossProfit', 'users', 'suppliers', 'suppliersTotalSales', 'totalGrossProfitItems', 
            'totalCartsCount', 'customerCategories', 'channelsTotalSales', 'municipalities', 'areasTotalSales'));
    }
}
