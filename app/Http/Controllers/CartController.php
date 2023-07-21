<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Traits\CollectionTrait;
use App\Enums\CompanyDetailType;
use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Enums\PurchaseOrderDetailType;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Item;
use App\Models\User;
use App\Models\Size;
use App\Http\Requests\CartRequest;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Traits\Cart\CartVoidable;
use App\Traits\CartItemInventorable;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\ComputeSaleTrait;
use App\Traits\GeneralInventorable;
use App\Traits\Receiptable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use AttributeAccessor;
use Dompdf\Options;
use PDF;

class CartController extends Controller
{
    use CartVoidable;
    use CollectionTrait;
    use CartItemInventorable;
    use ComputeSaleTrait;
    use GeneralInventorable;
    use ItemAdjustmentTrait;
    use Receiptable;

    public function index(Request $request)
    {
        return redirect()->route('bookings.index');

        $customers = Customer::all();

        $cart = $this->basket($request);

        if (session('customerId')) {
            $cart->customer_id = session('customerId');
            $cart->save();
        }

        $draftCarts = Cart::when(!auth()->user()->isCashier(), function ($query) {
            $query->where('user_id', auth()->user()->id);
        })->where('state', CartState::DRAFT)
            ->where('customer_id', '<>', null)
            ->where('id', '<>', $cart['id'])
            ->get();

        return view('cart.index', compact('cart', 'customers', 'draftCarts'));
    }

    public function checkout(Request $request, Cart $cart)
    {
        $vatable_sales = 0;

        $pricing = $cart->customer->pricing;


        $cartItemDiscount = 0;
        $total_sales = 0;

        foreach ($cart->cartItems as $cartItem) {
            $pricing && $pricingItem = $pricing->pricingItems()->where('item_id', $cartItem->item_id)->first();

            if (isset($pricingItem) && $pricingItem) {
                $cartItemDiscount = ((object_get($pricingItem, 'discount_rate', 0) / 100)
                    * $cartItem->price_with_tax) * $cartItem->quantity;
            } else {
                $cartItemDiscount = ((object_get($pricing, 'discount_rate', 0) / 100)
                    * ($cartItem->price_with_tax)) * $cartItem->quantity;
            }
            $total_sales += ($cartItem->price_with_tax * $cartItem->quantity) - $cartItemDiscount;
        }

        $payable = ($total_sales + $cart->delivery_charge) - $cart->discount;

        return view('cart.checkout', compact('cart', 'payable'));
    }

    public function charge(Request $request, Cart $cart)
    {
        if ($request->payment_type == CartPaymentType::CASH() && $request->payable > $request->cash) {
            return response()->json(['status' => 'error', 'message' => 'Cash must greater than or equal to payable.']);
        }

        if (!$cart->customer) {
            return response()->json(['status' => 'error', 'message' => 'Please add customer to this cart.']);
        }

        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->item->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->item->inventories->sortBy('purchase_date');
            } else {
                $inventories = $cartItem->item->inventories->sortByDesc('purchase_date');
            }

            if ($cartItem->quantity <= 0) {
                return response()->json(['status' => 'error', 'message' => $cartItem->item->name . ' quantity is 0. Please consider removing the item.']);
            }

            if ($inventories->sum('quantity') <= 0) {
                return response()->json(['status' => 'error', 'message' => $cartItem->item->name . ' is now out of stock.']);
            }

            $quantity = $cartItem->quantity;

            $cartItem->inventories()->detach(); // make sure to remove all pivot data

            DB::transaction(function () use ($cartItem, $inventories, $quantity) {
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $quantity) {
                        $pivotQty = $quantity;
                        $removeQuantity = $inventory->quantity - $quantity;
                        $quantity = 0;
                    } else {
                        $pivotQty = $inventory->quantity;
                        $removeQuantity = 0;
                        $quantity = $quantity - $inventory->quantity;
                    }

                    if ($pivotQty > 0) {
                        $cartItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                    }

                    $inventory->quantity = $removeQuantity;
                    $inventory->save();

                    if ($quantity === 0) {
                        continue;
                    }
                }

                $this->generateGeneralInventory($cartItem, GeneralInventoryType::getValue('CREDIT'));
            });
        }

        $this->computeSales($request, $cart);

        if ($cart->payment_type == CartPaymentType::CREDIT()) {
            return response()->json(['status' => 'credited', 'message' => 'Credited', 'customerId' => $cart->customer_id]);
        } else {
            return response()->json(['status' => 'success', 'message' => 'success', 'cartId' => $cart->id]);
        }
    }

    /**
     * Add the item as cart item to cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item $item
     * @return \Illuminate\Http\Response
     */
    public function addToCart(Request $request, Cart $cart, Item $item)
    {
        $cartItem = CartItem::where('cart_id', $cart->id)->where('item_id', $item->id)->first();

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->item()->associate($item);
            $cartItem->price = $item->price;
        }

        $totalSizeQuantity = AttributeAccessor::getTotalSizeQuantity($cartItem->sizes);
        $productAvailable = false;
        $quantityMessage = false;

        if ($request->state == 'increase') {
            if ($item->inventories->sum('quantity') > $cartItem->quantity) {
                $productAvailable = true;

                if ($cartItem->quantity < $totalSizeQuantity) {
                    $cartItem->quantity = $totalSizeQuantity;
                    $quantityMessage = 'The cart item quantity is less than the total quantity of sizes attached.';
                } else {
                    $cartItem->quantity += 1;
                }
                $cartItem->save();
            }
        }

        if ($request->state == 'decrease') {
            if ($cartItem->quantity > 0) {
                $productAvailable = true;

                if ($cartItem->quantity <= $totalSizeQuantity) {
                    $cartItem->quantity = $totalSizeQuantity;
                    $quantityMessage = 'Please remove one the sizes attached to the cart item to reduce the quantity.';
                } else {
                    $cartItem->quantity -= 1;
                    $productAvailable = true;
                }

                $cartItem->save();
            }
        }

        if ($request->state == 'manual') {
            if ($item->inventories->sum('quantity') >= $request->qty) {
                $productAvailable = true;
                if ($request->qty < $totalSizeQuantity) {
                    $quantityMessage = 'Please remove one the sizes attached to the cart item to reduce the quantity.';
                } else {
                    $cartItem->quantity = $request->qty;
                    $cartItem->save();
                }
            }
        }

        $request->cart_id = $cart->id;

        $cart = $this->basket($request);

        return view('cart.basket', compact('cart', 'item', 'productAvailable', 'quantityMessage'));
    }

    public function addToCartBySize(Request $request, Cart $cart, Item $item, Size $size)
    {
        $cartItem = CartItem::where('cart_id', $cart->id)->where('item_id', $item->id)->first();

        $productAvailable = false;

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->item()->associate($item);
            $cartItem->price = $item->price;
        }

        $totalSizeQuantity = AttributeAccessor::getTotalSizeQuantity($cartItem->sizes);
        $totalSizeQuantity += $size->quantity;

        if ($item->inventories->sum('quantity') >= $totalSizeQuantity) {
            $cartItem->quantity += $size->quantity;
            $productAvailable = true;
            $cartItem->save();

            $attachedSize = $cartItem->sizes()->where('sizes.id', $size->id)->first();

            if ($attachedSize) {
                $attachedSize->pivot->total++;
                $attachedSize->pivot->save();
            } else {
                $cartItem->sizes()->attach($size, ['total' => 1]);
            }
        }

        $request->cart_id = $cart->id;

        $cart = $this->basket($request);

        return view('cart.basket', compact('cart', 'item', 'productAvailable'));
    }

    public function detachSize(Cart $cart, CartItem $cartItem, Size $size)
    {
        $attachedSize = $cartItem->sizes()->where('sizes.id', $size->id)->first();

        if ($attachedSize->pivot->total > 1) {
            $attachedSize->pivot->total--;
            $attachedSize->pivot->save();
        } else {
            $cartItem->sizes()->detach($attachedSize);
        }

        $cartItem->quantity -= $attachedSize->quantity;

        $cartItem->save();

        return view('cart.basket', compact('cart'));
    }

    /**
     * Update the cart items of cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateBasket(Request $request)
    {
        $cart = $this->basket($request);

        return view('cart.basket', compact('cart'));
    }

    /**
     * Remove cart item from cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CartItem $cartItem
     * @return \Illuminate\Http\Response
     */
    public function removeItem(Request $request, CartItem $cartItem)
    {
        $cartItem->delete();

        $cart = $this->basket($request);

        return view('cart.basket', compact('cart'));
    }

    public function removeDraftCart(Request $request, Cart $cart)
    {
        $cart->delete();

        return redirect()->route('pos.index')->withStatus('Basket was deleted!');
    }

    /**
     * Discount to be deducted to checkout.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function addDiscount(Request $request, Cart $cart)
    {
        Validator::make($request->all(), [
            'title' => 'required|numeric|between:0,999999.99'
        ]);

        $cart->discount = $request->discount;

        $cart->save();

        return $request->discount;
    }

    public function addItemDiscount(Request $request, Cart $cart, CartItem $cartItem)
    {
        $cartItem->discount = $request->item_discount;

        $cartItem->save();

        return $cartItem;
    }

    public function deliveryCharge(Request $request, Cart $cart)
    {
        Validator::make($request->all(), [
            'title' => 'required|numeric|between:0,999999.99'
        ]);

        $cart->delivery_charge = $request->deliveryCharge;
        $cart->save();

        return $request->deliveryCharge;
    }

    public function addCustomer(Request $request, Cart $cart)
    {
        if ($request->attach === "1" && $request->customer) {
            $customer = Customer::find($request->customer);
            $cart->customer()->associate($customer);
            $cart->save();

            return ['action' => 'attach', 'message' => 'Customer is attached to this basket.'];
        }

        $cart->customer_id = null;
        $cart->save();

        return ['action' => 'detach', 'message' => 'Customer is detached to this basket.'];
    }

    public function details(Cart $cart)
    {
        return view('cart.details', compact('cart'));
    }

    public function adjustment(Cart $cart, CartItem $cartItem)
    {
        return view('cart.adjustment', compact('cart', 'cartItem'));
    }

    public function printRefundItems(Cart $cart)
    {
        $cartItems = CartItem::where('cart_id', $cart->id)->get();
        foreach ($cartItems as $cartItem) {
            foreach ($cartItem->refunds as $refund) {
                $refundDate = $refund->created_at;
            }
        }
        $currentDateAndTime = date('F j, Y h:i:sa');
        $companyLogo = CompanyDetail::where('type', CompanyDetailType::LOGO())->first();
        $preparedBy = CompanyDetail::where('type', PurchaseOrderDetailType::PREPARED_BY())->first();
        $checkedBy = CompanyDetail::where('type', PurchaseOrderDetailType::CHECKED_BY())->first();
        $requestedBy = CompanyDetail::where('type', PurchaseOrderDetailType::REQUESTED_BY())->first();
        $approvedBy = CompanyDetail::where('type', PurchaseOrderDetailType::APPROVED_BY())->first();

        return view('reports.details.print-refund-items', compact(
            'cart',
            'cartItems',
            'companyLogo',
            'preparedBy',
            'checkedBy',
            'requestedBy',
            'approvedBy',
            'currentDateAndTime',
            'refundDate'
        ));
    }

    public function adjustmentCartItem(ItemAdjustmentRequest $request, Cart $cart, CartItem $cartItem)
    {
        $this->createCartItemAdjustment($request, $cart, $cartItem);

        return redirect()->route('cart.details', $cart->id)->withStatus('The items was adjusted successfully!');
    }

    private function basket($request)
    {
        if ($request->cart_id) {
            $cart = Cart::with(['cartItems.item'])
                ->when(!auth()->user()->isCashier(), function ($query) {
                    $query->where('user_id', auth()->user()->id);
                })->where('id', $request->cart_id)
                ->where('state', CartState::DRAFT)
                ->first();
        } else {
            $cart = Cart::with(['cartItems.item'])
                ->when(!auth()->user()->isCashier(), function ($query) {
                    $query->where('user_id', auth()->user()->id);
                })->where('customer_id', null)
                ->where('state', CartState::DRAFT)
                ->first();
        }

        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }

        return $cart;
    }

    /**
     * Generate a unique reference number.
     *
     * @param  int    $cartId
     * @return string $referenceNumber
     */
    private function referenceNumber($cartId)
    {
        return date('Y-m-d') . '-' . $cartId;
    }

    public function addSalesInvoice(Cart $cart)
    {
        return view('cart.add.sales_invoice_number', compact('cart'));
    }

    public function storeSalesInvoice(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Sales invoice number was added!');
    }

    public function addDriver(Cart $cart)
    {
        $users = User::all('id', 'name');

        return view('cart.add.driver', compact('cart', 'users'));
    }

    public function storeDriver(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Driver was added!');
    }

    public function setDueDate(Cart $cart, CollectionTransaction $collectionTransaction)
    {
        return view('cart.add.due_date', compact('cart', 'collectionTransaction'));
    }

    public function storeDueDate(CartRequest $request, Cart $cart, CollectionTransaction $collectionTransaction)
    {
        $cart->fill($request->validated());

        $cart->due_date_at = Carbon::createFromFormat('m/d/Y', $request->due_date_at);

        $cart->user()->associate($request->user())->save();

        $collectionTransaction->due_date_at = $cart->due_date_at;
        $collectionTransaction->update();

        return redirect()->route('collections.transactions', $cart->customer->id)->withStatus('Due date was set!');
    }

    public function addDeliveryReceiptNumber(Cart $cart)
    {
        return view('cart.add.delivery_receipt_number', compact('cart'));
    }

    public function storeDeliveryReceiptNumber(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Delivery receipt number was added!');
    }

    public function attachSalesman(Cart $cart)
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('name', '!=', 'Super Admin');
        })->orWhereDoesntHave('roles')->get();

        return view('cart.add.salesman', compact('cart', 'users'));
    }

    public function storeSalesman(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        $cart->booking->salesman_id = $cart->salesman_id;
        $cart->booking->save();

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Salesman was attached!');
    }

    public function setReceiptDate(Cart $cart)
    {
        return view('cart.add.receipt_date', compact('cart'));
    }

    public function storeReceiptDate(CartRequest $request, Cart $cart)
    {
        $cart->fill($request->validated());
        $cart->receipt_date = Carbon::parse($request->receipt_date)->format('Y-m-d H:i:s');

        $cart->user()->associate($request->user())->save();

        foreach ($cart->cartItems as $cartItem) {
            $cartItem->receipt_date = $cart->receipt_date;
            $cartItem->save();
        }

        $receipt = $cart->receipts()->where('is_first_receipt', true)->first();
        $receipt->receipt_date = $cart->receipt_date;
        $receipt->save();

        foreach ($receipt->receiptItems as $receiptItem) {
            $receiptItem->receipt_date = $receipt->receipt_date;
            $receiptItem->save();
        }

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Receipt date was set!');
    }

    public function addPurchaseOrderNumber(Cart $cart)
    {
        return view('cart.add.purchase_order_number', compact('cart'));
    }

    public function storePurchaseOrderNumber(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Delivery receipt number was added!');
    }

    public function addShipTo(Cart $cart)
    {
        return view('cart.add.ship_to', compact('cart'));
    }

    public function storeShipTo(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Ship to was added!');
    }

    public function addRemarks(Cart $cart)
    {
        return view('cart.add.remarks', compact('cart'));
    }

    public function storeRemarks(CartRequest $request, Cart $cart)
    {
        $this->validateCart($request, $cart);

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Remarks was added!');
    }

    public function validateCart(CartRequest $request, Cart $cart)
    {
        $cart->fill($request->validated());

        $cart->user()->associate($request->user())->save();
    }

    public function generateCartReceipt(Cart $cart)
    {
        $response = json_decode($this->generateReceipt($cart)->content(), true);

        return redirect()->route('cart.details', $cart->id)->with([$response['type'], $response['message']]);
    }

    public function detachSalesman(Cart $cart)
    {
        $cart->salesman_id = null;
        $cart->save();

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Salesman was detached!');
    }

    public function voidCart(Cart $cart)
    {
        $this->setCartToVoid($cart);
        return redirect()->route('reports.receiptDetail', $cart->id)
            ->withStatus('The cart is now voided!');
    }

    public function setExpiration(Cart $cart)
    {
        $receipt = $cart->receipts()->orderByDesc('id')->latest()->first();

        return view('cart.add.expiration', compact('cart', 'receipt'));
    }

    public function setExpirationStore(Request $request, Cart $cart)
    {
        $validatedData = Validator::make($request->all(), [
            'receipt_item_id' => ['required', 'exists:receipt_items,id'],
            'lot_number' => ['nullable'],
            'expiration_date' => ['required', 'date']
        ])->validate();

        $lotNumber = $validatedData['lot_number'];
        $expirationDate = Carbon::parse($validatedData['expiration_date'])->format('F j, Y');

        $expiration = $lotNumber
            ? 'Lot No.: ' . $lotNumber . ' | ' . 'EXP: ' . $expirationDate
            : 'EXP: ' . $expirationDate;

        $receiptItem = ReceiptItem::find($validatedData['receipt_item_id']);
        $receiptItem->expiration = $expiration;
        $receiptItem->save();

        return redirect()->route('reports.receiptDetail', $cart->id)->withStatus('Item Expiration was set!');
    }

    public function printCartReceipt(Request $request, Cart $cart)
    {
        $endingPageCount = (int) ((object_get($request, 'page', 1) * object_get($request, 'perPage', 19)));
        $startingPageCount = (int) (($endingPageCount - object_get($request, 'perPage', 19)) + 1);
        $printTotal = (int) $request->printTotal;

        $latestReceipt = Receipt::selectRaw('receipts.*')
            ->selectRaw('customers.company as customer')
            ->selectRaw('customers.tin')
            ->selectRaw('customers.street')
            ->selectRaw('customers.payment_terms')
            ->selectRaw("CONCAT_WS(', ', barangays.name, municipalities.name) AS address")
            ->join('customers', 'customers.id', 'receipts.customer_id')
            ->leftJoin('municipalities', 'municipalities.id', 'customers.municipality_id')
            ->leftJoin('barangays', 'barangays.id', 'customers.barangay_id')
            ->where('cart_id', $cart->id)
            ->latest()
            ->first();

        $companyName = CompanyDetail::select('content')
            ->where('type', CompanyDetailType::NAME)
            ->pluck('content')
            ->first();

        $companyAddress = CompanyDetail::select('content')
            ->where('type', CompanyDetailType::ADDRESS)
            ->pluck('content')
            ->first();

        $receiptLogo = File::select('url')
            ->where('file_type', CompanyDetail::class)
            ->pluck('url')
            ->first();

        $subquery = DB::table('receipt_items')
            ->select(
                DB::raw('
                    receipt_items.*,
                    name, 
                    CEIL(CHAR_LENGTH(name) / 60) AS name_divisible_count, 
                    @cumulative_count := @cumulative_count + CEIL(CHAR_LENGTH(name) / 60) 
                    AS cumulative_count
                ')
            )->crossJoin(DB::raw('(SELECT @cumulative_count := 0) AS init'))
            ->join('items', 'items.id', 'receipt_items.item_id')
            ->whereIn(
                'receipt_items.id',
                ReceiptItem::selectRaw('MIN(id) AS id')
                    ->groupBy('item_id', 'size_quantity', 'unit_of_measurement')
                    ->where('receipt_id', $latestReceipt->id)
                    ->pluck('id')
            );

        $receiptItems = DB::table(DB::raw("({$subquery->toSql()}) as subquery"))
            ->mergeBindings($subquery)
            ->whereBetween('cumulative_count', [$startingPageCount, $endingPageCount])
            ->get();

        $totalSales = $cart->total_sales + ($cart->total_item_discount + $cart->discount);
        $salesAfterDiscount = $cart->total_sales - ($cart->total_item_discount + $cart->discount);

        $vat = $salesAfterDiscount * env('TAX');
        $vatableSales = (float) bcsub($totalSales, getVatAmount($totalSales), 2);
        $remainingItemSpace = (int) (19 - object_get($receiptItems->last(), 'cumulative_count', 0));

        $options = new Options([
            'isPHPEnabled' => true,
            'margin-top' => '5mm',
            'margin-bottom' => '5mm',
            'margin-right' => '5mm',
            'margin-left' => '5mm'
        ]);

        $pdf = PDF::loadView('cart.pdf.index', compact(
            'companyName',
            'companyAddress',
            'latestReceipt',
            'receiptLogo',
            'receiptItems',
            'remainingItemSpace',
            'vatableSales',
            'totalSales',
            'vat',
            'cart',
            'printTotal'
        ));
        $pdf->setOptions([
            'isPHPEnabled' => true,
            'margin-top' => 0,
            'margin-bottom' => 0,
            'margin-right' => 0,
            'margin-left' => 0
        ]);

        return $pdf->stream($cart->reference_number . '-receipt-detail.pdf');
    }
}
