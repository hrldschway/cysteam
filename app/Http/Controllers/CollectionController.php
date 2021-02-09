<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Collection;
use App\Models\Customer;
use App\Http\Requests\CollectionRequest;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\CartPaymentType;
use App\Models\Debt;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::whereHas('collections')->get();

        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->where('is_paid', '!=', 1)
                                ->paginate(15)->sortBy(function ($query) {
                                    return $query->collect->due_date_at;
                                });
        
        return view('collection.index', compact('customers', 'collections'));
    }

    /**
     * Get the transactions of customer.
     *
     * @param Customer $customer
     * @return \Illuminate\Http\Response
     */
    public function transaction(Customer $customer)
    {
        return view('collection.transaction', compact('customer'));
    }

    public function dues()
    {
        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->where('is_paid', '!=', 1)
                                ->paginate(15)->sortBy(function ($query) {
                                    return $query->collect->due_date_at;
                                });
                    
        return view('collection.due', compact('collections'));
    }

    public function overdue()
    {
        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->where('is_paid', '!=', 1)
                                ->paginate(15)->sortBy(function ($query) {
                                    return $query->collect->due_date_at;
                                });

        return view('collection.overdue', compact('collections'));
    }
}
