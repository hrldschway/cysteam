<?php

namespace App\Http\Controllers;

use App\Models\CollectionTransaction;
use App\Models\Collection;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CollectionTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $customers = Customer::whereHas('collections')->paginate(15);

        // $totalCustomers = Customer::whereHas('collections')->count();

        // $totalReceivables = Customer::whereHas('collections', function ($query) {
        //     $query->where('is_paid', 0);
        // })->get();

        // $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
        //                         ->paginate(15)->sortBy('due_date_at');

        // $dueCount = $collections->where('is_paid', '!=', 1)->whereNotNull('due_date_at')->count();
        
        // return view('collection.index', compact('customers', 'collections', 'dueCount', 'totalCustomers', 'totalReceivables'));
        return '';
    }

    /**
     * Get the transactions of customer.
     *
     * @param Customer $customer
     * @return \Illuminate\Http\Response
     */
    public function transaction(Customer $customer)
    {
        return ''; //view('collection.transaction', compact('customer'));
    }

    public function dues()
    {
        // $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
        //                         ->where('is_paid', '!=', 1)
        //                         ->paginate(15)->sortBy('due_date_at');
                                
        // $dueCount = $collections->where('due_date_at', '>=', Carbon::today()->toDateString())->count();

        // $dueTodayCount = $collections->where('due_date_at', Carbon::today())->count();

        // $overdueCount = $collections->where('due_date_at', '<', Carbon::today()->toDateString())->whereNotNull('due_date_at')->count();

        // return view('collection.due', compact('collections', 'dueCount', 'overdueCount', 'dueTodayCount'));
        return '';
    }

    public function overdue()
    {
        // $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
        //                         ->where('is_paid', '!=', 1)
        //                         ->where('due_date_at', '<', Carbon::today()->toDateString())
        //                         ->whereNotNull('due_date_at')
        //                         ->paginate(15)->sortBy('due_date_at');

        // return view('collection.overdue', compact('collections'));
        return '';
    }

    public function payments(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        return view('collection.payment', compact('collection', 'collectionTransaction'));
    }
}
