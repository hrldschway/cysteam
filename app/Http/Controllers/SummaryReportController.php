<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\Request;

class SummaryReportController extends Controller
{
    public function index(Request $request,User $user, Cart $cart)
    {
        $filter = $request->filter;

        $totalUsers = User::whereHas('sales', function ($query) use ($filter) {
            $query->filterByDate($filter);
        })->get();

        $totalGrossProfit = $totalUsers->sum('salesperson_gross_profit');
        
        $users = User::where('name', 'LIKE', '%' . $request->searchQuery . '%')
            ->whereHas('sales', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->paginate(15);

        $users->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end, 
                        ]);

        return view('reports.summaryReport.index', compact('totalGrossProfit', 'users'));
    }
}
