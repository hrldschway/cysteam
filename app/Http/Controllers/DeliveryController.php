<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Delivery;
use App\Models\User;
use App\Http\Requests\DeliveryRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $deliveries = Delivery::latest()->paginate();

        $deliveries->appends(['searchQuery' => $request->searchQuery]);

        return view('delivery.index', compact('deliveries'));
    }

    public function create()
    {
        $customers = Customer::orderBy('company')->get();

        $users = User::orderBy('name')->get();

        return view('delivery.create', compact('customers', 'users'));
    }

    public function show(Delivery $delivery)
    {
        return view('delivery.show', compact('delivery'));
    }

    public function store(DeliveryRequest $request)
    {
        $delivery = new Delivery($request->validated());

        $delivery->delivery_date_at = Carbon::createFromFormat('m/d/Y', $request->delivery_date_at);

        $delivery->user_id = auth()->user()->id;

        $delivery->save();

        return redirect()->route('deliveries.show', compact('delivery'))->withStatus('The delivery was created.');
    }

    public function edit(Delivery $delivery)
    {
        $customers = Customer::orderBy('company')->get();

        $users = User::orderBy('name')->get();

        return view('delivery.edit', compact('delivery', 'customers', 'users'));
    }

    public function update(DeliveryRequest $request, Delivery $delivery)
    {
        $delivery->fill($request->validated());
        
        $delivery->delivery_date_at = Carbon::createFromFormat('m/d/Y', $request->delivery_date_at);

        $delivery->user_id = auth()->user()->id;
        
        $delivery->save();

        return redirect()->route('deliveries.show', compact('delivery'));
    }
}
