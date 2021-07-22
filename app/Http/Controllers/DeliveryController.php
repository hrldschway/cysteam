<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\User;
use App\Http\Requests\DeliveryRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Optix\Media\MediaUploader;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\Receiptable;

class DeliveryController extends Controller
{
	use ItemAdjustmentTrait, Receiptable;
    public function index(Request $request)
    {
		$cart = Cart::find(1);
		$this->recalculateSales($cart);
		$this->generateReceipt($cart, true);

		dd($cart);
        // $totalDeliveredDelivery = Delivery::where('is_delivered', 1)->count();

        // $totalPendingDelivery = Delivery::where('delivered_at', '>=', Carbon::today())->where('is_delivered', 0)->count();

        // $totalOverdueDelivery = Delivery::where('delivered_at', '<', Carbon::today())->where('is_delivered', 0)->count();

        // return view('delivery.index', compact('totalDeliveredDelivery', 'totalPendingDelivery', 'totalOverdueDelivery'));
    }

    public function create()
    {
        $customers = Customer::orderBy('company')->get();

        $users = User::whereHas('roles', function($query) {
            $query->where('name', '!=', 'Super Admin');
        })->orWhereDoesntHave('roles')->get();

        return view('delivery.create', compact('customers', 'users'));
    }

    public function show(Request $request, Delivery $delivery)
    {
        $carts = $delivery->carts()->paginate();

        $carts->appends(['searchCart' => $request->searchCart]);

        return view('delivery.show', compact('delivery', 'carts'));
    }

    public function store(DeliveryRequest $request)
    {
        $delivery = new Delivery($request->validated());

        $delivery->delivered_at = Carbon::createFromFormat('m/d/Y', $request->delivered_at);

        $delivery->user_id = auth()->user()->id;

        $delivery->save();

        if($request->hasFile('image')) {
            $media = MediaUploader::fromFile($request->file('image'))->upload();

            $delivery->attachMedia($media, 'images');

            $delivery->attachMedia($media, 'thumbnails');
        }

        if($request->cartId && Cart::where('id', $request->cartId)->exists()) {
            $cart = Cart::find($request->cartId);

            $delivery->carts()->attach($cart);
    
            $delivery->amount = $delivery->carts->sum('total_sales');
    
            $delivery->save();
        }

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
        
        $delivery->delivered_at = Carbon::createFromFormat('m/d/Y', $request->delivered_at);

        $delivery->user_id = auth()->user()->id;
        
        $delivery->save();
        
        if($request->hasFile('image')) {
            $media = MediaUploader::fromFile($request->file('image'))->upload();

            $delivery->attachMedia($media, 'images');

            $delivery->attachMedia($media, 'thumbnails');
        }

        return redirect()->route('deliveries.show', compact('delivery'));
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        
        return redirect()->route('deliveries.index')->withStatus('Delivery was deleted.');
    }

    public function attachCartForm(Delivery $delivery)
    {
        $carts = Cart::whereDoesntHave('deliveries')->get();

        return view('delivery.attach.cart', compact('delivery', 'carts'));
    }

    public function attachCart(Request $request, Delivery $delivery)
    {
        $cart = Cart::find($request->cart_id);

        $delivery->carts()->attach($cart);

        $delivery->amount = $delivery->carts->sum('total_sales');

        $delivery->save();

        return redirect()->route('deliveries.show', compact('delivery'))
            ->withStatus(($delivery->carts()->count() > 1 ? 'Carts were' : 'Cart was') . ' attached to delivery.');
    }

    public function detachCart(Delivery $delivery, Cart $cart)
    {
        $delivery->carts()->detach($cart);

        $delivery->amount = $delivery->carts->sum('total_sales');

        $delivery->save();

        return redirect()->route('deliveries.show', compact('delivery'))
            ->withStatus('Cart was detached to delivery.');
    }

}
