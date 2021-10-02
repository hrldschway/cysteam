<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use Carbon\Carbon;

class ReceiptController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter;

        if ($request->receipt_type  == "si") {
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
                    })->whereNotNull('si_number')
                    ->when($filter == 'today', function ($query) {
                        $query->whereDate('receipt_date', Carbon::now());
                    })->when($filter == 'range', function ($query) {
                        $query->whereDate('receipt_date', '>=' , request()->start)
                            ->whereDate('receipt_date', '<=' , request()->end);
                    })->orderByDesc('id')->paginate();
        }else if ($request->receipt_type  == "dr"){
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
                    })->whereNotNull('dr_number')
                    ->when($filter == 'today', function ($query) {
                        $query->whereDate('receipt_date', Carbon::now());
                    })->when($filter == 'range', function ($query) {
                        $query->whereDate('receipt_date', '>=' , request()->start)
                            ->whereDate('receipt_date', '<=' , request()->end);
                    })->orderByDesc('id')->paginate();
        }else{
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
                    })->when($filter == 'today', function ($query) {
                        $query->whereDate('receipt_date', Carbon::now());
                    })->when($filter == 'range', function ($query) {
                        $query->whereDate('receipt_date', '>=' , request()->start)
                            ->whereDate('receipt_date', '<=' , request()->end);
                    })->orderByDesc('id')->paginate();
        }

        $totalCarts = Cart::where('state', CartState::COMPLETED)
                ->when($filter == 'today', function ($query) {
                    $query->whereDate('receipt_date', Carbon::now());
                })->when($filter == 'range', function ($query) {
                    $query->whereDate('receipt_date', '>=' , request()->start)
                        ->whereDate('receipt_date', '<=' , request()->end);
                })->get();

        $totalCartsCount = $totalCarts->count();
        $totalCustomersCount = $totalCarts->unique('customer_id')->count();
        $totalEmployeesCount = $totalCarts->unique('salesman_id')->count();
        $totalSales = $totalCarts->sum('total_sales');

        $carts->appends([
            'filter' => $request->filter, 
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery]);

        return $carts->isEmpty() ? view('receipt.empty', compact('filter')) : view('receipt.index' , compact('totalCartsCount', 'totalCustomersCount', 'totalEmployeesCount', 'totalSales', 'carts', 'filter'));  
    }
}
