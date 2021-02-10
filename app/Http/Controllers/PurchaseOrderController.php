<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderModeOfPayment;
use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Traits\AttachTrait;
use App\Http\Requests\PurchaseOrderRequest;
use Illuminate\Http\Request;
use PDF;

class PurchaseOrderController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $state
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'All')
    {
        $state = ucwords(str_replace('-', ' ', $state));

        $purchaseOrders = PurchaseOrder::purchaseOrders($state, $request->get('searchPurchaseOrder'))->orderByDesc('created_at')->orderBy('state')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.index', compact('purchaseOrders', 'state'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        $modeOfPayments = PurchaseOrderModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        $accountTypes = AccountType::getValues();

        return view('purchase_orders.edit', compact('purchaseOrder', 'modeOfPayments', 'paymentTerms', 'accountTypes'));
    }

    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->fill($request->validated());

        if($purchaseOrder->mode_of_payment == PurchaseOrderModeOfPayment::CASH()) {
            $purchaseOrder->bank = null;
            $purchaseOrder->check_number = null;
        }

        $purchaseOrder->save();

        if($purchaseOrder->payable) {
            $purchaseOrder->payable()->update([
                'due_date_at' => $request->due_date_at, 
                'account_type' => $request->account_type
            ]);
        } else {
            $purchaseOrder->payable()->create([
                'due_date_at' => $request->due_date_at, 
                'account_type' => $request->account_type
            ]);
        }

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order was updated.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems($request->get('searchPurchaseOrderItem'))->paginate(15, ['*'], 'purchaseOrderItemPage');

        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $request->get('searchPurchaseOrderItem')]);

        return view('purchase_orders.show', compact('purchaseOrder', 'purchaseOrderItems'));
    }

    /**
     * Set the state of purchase order to In Progress.
     *
     * @param  \App\Models\PurchaseOrder $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function inProgress(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order was set to In Progress.');
    }

    public function print(PurchaseOrder $purchaseOrder)
    {
        $pdf = PDF::loadView('pdf.purchase-order', compact('purchaseOrder'));

        return $pdf->download('purchase-order.pdf');
    }

}
