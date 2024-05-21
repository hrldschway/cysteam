<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Merchandiser;
use App\Models\MerchandiserCustomer;
use App\Models\MerchandiserCustomerItem;
use App\Models\MerchandiserPurchaseOrder;
use App\Models\User;
use Illuminate\Http\Request;

class MerchandiserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('merchandiser.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Merchandiser  $merchandiser
     * @return \Illuminate\Http\Response
     */
    public function show(Merchandiser $merchandiser)
    {
        return view('merchandiser.show', compact('merchandiser'));
    }

    public function customers(Merchandiser $merchandiser)
    {
        return view('merchandiser.details.customers.index', compact('merchandiser'));
    }

    public function purchaseOrders(Merchandiser $merchandiser)
    {
        return view('merchandiser.details.purchase-orders.index', compact('merchandiser'));
    }

    public function purchaseOrderItems(Merchandiser $merchandiser, MerchandiserPurchaseOrder $merchandiserPurchaseOrder)
    {
        return view('merchandiser.details.purchase-orders.details', 
            compact('merchandiser', 'merchandiserPurchaseOrder'));
    }

    public function customerDetails(Merchandiser $merchandiser, MerchandiserCustomer $merchandiserCustomer)
    {
        return view('merchandiser.details.customers.details', 
            compact('merchandiser', 'merchandiserCustomer'));
    }

    public function inventories(Merchandiser $merchandiser, MerchandiserCustomer $merchandiserCustomer, MerchandiserCustomerItem $merchandiserCustomerItem)
    {
        return view('merchandiser.details.customers.items.details', 
            compact('merchandiser', 'merchandiserCustomer', 'merchandiserCustomerItem'));
    }

    public function users(Request $request)
	{
        $query = User::where('is_suspended', false);

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function selectCustomers(Request $request)
	{
        $query = Customer::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function selectItems(Request $request)
	{
        $query = Item::where('item_type', ItemType::GOODS);

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function selectCarts(Request $request, Customer $customer)
    {
        $query = Cart::where('customer_id', $customer->id)
            ->select('id')
            ->selectRaw("CONCAT(
                IF(si_number IS NULL, '', CONCAT('SI: #', si_number, ' - ₱', FORMAT(total_sales, 2))),
                IF(dr_number IS NULL, '', CONCAT('DR: #', dr_number, ' - ₱', FORMAT(total_sales, 2)))
            ) as text")
            ->whereDoesntHave('merchandiserCustomerInventories');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('si_number', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->search . '%');
            });
        }

        $query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
