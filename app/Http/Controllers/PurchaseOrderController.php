<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\PurchaseOrderModeOfPayment;
use App\Enums\PurchaseOrderState;
use App\Enums\ReceiptDetailType;
use App\Exports\PurchaseOrderExport;
use App\Http\Requests\PurchaseOrderRequest;
use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use App\Traits\AttachTrait;
use App\Traits\DiscountTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDF;

class PurchaseOrderController extends Controller
{
    use AttachTrait, DiscountTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $state
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'All')
    {
        $totalDuePurchaseOrder = PurchaseOrder::where('due_date_at', '>=', Carbon::today()->toString())->where('is_paid', false)->count();

        $deliveryToday = PurchaseOrder::where('expected_delivery_at', Carbon::today())->where('is_paid', false)->count();

        $totalPendingPurchaseOrder = PurchaseOrder::where('state', PurchaseOrderState::IN_PROGRESS())->count();

        $purchaseOrders = PurchaseOrder::all();

        return $purchaseOrders->isEmpty() ? view('purchase_orders.empty') : view('purchase_orders.index', compact('totalDuePurchaseOrder', 'totalPendingPurchaseOrder', 'deliveryToday'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        $modeOfPayments = PurchaseOrderModeOfPayment::getValues();
        $receiptTypes = ['Delivery Receipt', 'Sales Invoice', 'Original Receipt'];
        $paymentTerms = PaymentTerms::getValues();

        return view('purchase_orders.edit', compact('purchaseOrder', 'modeOfPayments', 'paymentTerms', 'receiptTypes'));
    }

    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->fill($request->validated());
        $purchaseOrder->due_date_at = Carbon::createFromFormat('m/d/Y', $request->due_date_at);
        $purchaseOrder->expected_delivery_at = Carbon::createFromFormat('m/d/Y', $request->expected_delivery_at);

        if ($purchaseOrder->mode_of_payment == PurchaseOrderModeOfPayment::CASH()) {
            $purchaseOrder->bank = null;
            $purchaseOrder->check_number = null;
        }

        $purchaseOrder->save();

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

    public function dues(Request $request)
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders('All', $request->get('searchPurchaseOrder'))
            ->where('due_date_at', '>=', Carbon::now()->toString())->where('is_paid', false)
            ->latest()->orderBy('state')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.dashboard.dues', compact('purchaseOrders'));
    }

    public function paid(Request $request)
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders('All', $request->get('searchPurchaseOrder'))
            ->where('is_paid', true)->latest()->orderBy('state')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.dashboard.paid', compact('purchaseOrders'));
    }

    public function pending(Request $request)
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders(PurchaseOrderState::IN_PROGRESS(), $request->get('searchPurchaseOrder'))
            ->where('state', PurchaseOrderState::IN_PROGRESS())
            ->latest()->orderBy('state')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.dashboard.pending', compact('purchaseOrders'));
    }

    public function delivery(Request $request)
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders('All', $request->get('searchPurchaseOrder'))
            ->where('expected_delivery_at', Carbon::today())->where('is_paid', false)
            ->latest()->orderBy('state')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.dashboard.delivery', compact('purchaseOrders'));
    }

    public function applySalesDiscount(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->is_discounts_applied) {
            return [
                "status" => "error"
            ];
        }

        $totalSales = 0;
        $totalDiscount = 0;
        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $totalSales += round($purchaseOrderItem->quantity * $purchaseOrderItem->discounted_price, 2);
        }

        foreach ($purchaseOrder->supplier->supplierDiscounts as $supplierDiscount) {
            $newItemDiscount = 0;
            if ($supplierDiscount->is_percentage) {
                $newItemDiscount = round($totalSales * ($supplierDiscount->discount / 100), 2);
                $totalDiscount += $newItemDiscount;
                $totalSales = round($totalSales - ($totalSales * ($supplierDiscount->discount / 100)), 2);
            } else {
                $newItemDiscount = round($totalSales - $supplierDiscount->discount, 2);
                $totalSales = $newItemDiscount;
                $totalDiscount += $newItemDiscount;
            }
        }

        $newDiscountPerTotalItem = $totalDiscount / $purchaseOrder->purchaseOrderItems->count();

        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - round($newDiscountPerTotalItem / $purchaseOrderItem->quantity, 2);
            $purchaseOrderItem->save();
        }

        $purchaseOrder->is_discounts_applied = 1;
        $purchaseOrder->save();

        return [
            "totalSales" => $totalSales,
            "totalDiscount" => $totalDiscount,
            "status" => "success"
        ];
    }

    public function refreshDiscounts(PurchaseOrder $purchaseOrder)
    {
        $this->calculatePurchaseDiscounts($purchaseOrder);

        return redirect()->route('purchaseOrders.show', $purchaseOrder->id)->withStatus('Refresh Discount successful!');
    }

    public function setDueDate(PurchaseOrder $purchaseOrder)
    {
        return view('purchase_orders.attach.due_date', compact('purchaseOrder'));
    }

    public function storeDueDate(Request $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->due_date_at = Carbon::createFromFormat('m/d/Y', $request->due_date_at);
        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', $purchaseOrder->id)->withStatus('Due date was attached.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->state != PurchaseOrderState::COMPLETED) {
            $purchaseOrder->state = PurchaseOrderState::CANCELLED;
            $purchaseOrder->save();

            return redirect()->route('purchaseOrders.show', $purchaseOrder->id)->withStatus('Purchase Order was canceled!');
        }

        return redirect()->route('purchaseOrders.show', $purchaseOrder->id)->withStatus('Unable to cancel Purchase Order!');
    }

    public function purchaseOrderReport(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        return view('purchase_orders.purchaseOrderReport', compact('purchaseOrder', 'purchaseOrderItem'));
    }

    public function purchaseOrderPrint(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $companyLogo = File::where('file_type', CompanyDetail::class)->first()->url;
        $companyAddress = CompanyDetail::where('type', CompanyDetailType::ADDRESS())->first();
        $companyTelNo = CompanyDetail::where('type', CompanyDetailType::TELEPHONE_NO())->first();
        $companyMobileNo = CompanyDetail::where('type', CompanyDetailType::MOBILE_NO())->first();
        $companyEmailAddress = CompanyDetail::where('type', CompanyDetailType::EMAIL())->first();
        $preparedBy = CompanyDetail::where('type', PurchaseOrderDetailType::PREPARED_BY())->first();
        $checkedBy = CompanyDetail::where('type', PurchaseOrderDetailType::CHECKED_BY())->first();
        $requestedBy = CompanyDetail::where('type', PurchaseOrderDetailType::REQUESTED_BY())->first();
        $approvedBy = CompanyDetail::where('type', PurchaseOrderDetailType::APPROVED_BY())->first();
        $footNote = CompanyDetail::where('type', ReceiptDetailType::FOOT_NOTE())->first();

        return view('purchase_orders.purchaseOrderPrint', compact(
            'purchaseOrder',
            'purchaseOrderItem',
            'companyLogo',
            'companyAddress',
            'companyTelNo',
            'companyMobileNo',
            'companyEmailAddress',
            'preparedBy',
            'checkedBy',
            'requestedBy',
            'approvedBy',
            'footNote'
        ));
    }

    public function addDescription(PurchaseOrder $purchaseOrder)
    {
        return view('purchase_orders.description', compact('purchaseOrder'));
    }

    public function storeDescription(Request $request, PurchaseOrder $purchaseOrder)
    {
        Validator::make($request->all(), [
            'description' => ['bail', 'required']
        ])->validate();

        $purchaseOrder->description = $request->description;
        $purchaseOrder->save();

        return redirect()->route('payableTransactions.index')->withStatus('Description was added!');
    }

    public function materialReceivingReport(PurchaseOrder $purchaseOrder)
    {
        return view('purchase_orders.material_receiving_report', compact('purchaseOrder'));
    }

    public function printMaterialReceivingReport(Request $request, PurchaseOrder $purchaseOrder)
    {
        $selectedBatchNumber = $request->batchNumber ? $request->batchNumber : null;
        $receiptEntryInventories = PurchaseOrder::getReceiptEntryInventoriesForBatch($purchaseOrder, $selectedBatchNumber)->get();

        if ($receiptEntryInventories->isEmpty()) {
            return redirect()->route('purchaseOrders.show', $purchaseOrder->id)
                ->withError('No receipt entry inventory for batch ' . $selectedBatchNumber . '.');
        }

        $printDateTime = Carbon::now()->format('F j, Y H:i:s A');
        $companyLogo = object_get(CompanyDetail::select('content')->where('type', CompanyDetailType::LOGO())->first(), 'content');
        $preparedBy = $request->preparedBy ? $request->preparedBy : object_get(CompanyDetail::select('content')
            ->where('type', PurchaseOrderDetailType::PREPARED_BY())->first(), 'content');
        $checkedBy = $request->checkedBy ? $request->checkedBy : object_get(CompanyDetail::select('content')
            ->where('type', PurchaseOrderDetailType::CHECKED_BY())->first(), 'content');
        $approvedBy = $request->approvedBy ? $request->approvedBy : object_get(CompanyDetail::select('content')
            ->where('type', PurchaseOrderDetailType::APPROVED_BY())->first(), 'content');
        $footNote = object_get(CompanyDetail::select('content')->where('type', ReceiptDetailType::FOOT_NOTE())->first(), 'content');
        $receiptEntryInventoryTotalAmount = $receiptEntryInventories->sum('total_amount');
        $receiptEntryInventoryVatAmount = getVatAmount($receiptEntryInventoryTotalAmount);
        $receiptEntryInventoryWithoutVatAmount = $receiptEntryInventoryTotalAmount - $receiptEntryInventoryVatAmount;
        $payableTransaction = PurchaseOrder::getPayableTransaction($purchaseOrder, $receiptEntryInventoryTotalAmount)->first();
        $purchaseRequest = PurchaseRequest::where('id', $purchaseOrder->purchase_request_id)->first();
        $endUser = object_get($request, 'endUser', object_get($purchaseRequest->user, 'name'));
        $remarks = object_get($request, 'remarks', object_get($purchaseRequest, 'description'));
        $batchDetails = ReceiptEntryInventory::whereIn(
            'purchase_order_item_id',
            PurchaseOrderItem::select('id')
                ->where('purchase_order_id', $purchaseOrder->id)
                ->pluck('id')
        )->where('batch', $selectedBatchNumber)->first();

        $pdf = PDF::loadView('purchase_orders.pdf.material_receiving_report.index', compact(
            'purchaseOrder',
            'selectedBatchNumber',
            'receiptEntryInventories',
            'printDateTime',
            'companyLogo',
            'endUser',
            'preparedBy',
            'batchDetails',
            'checkedBy',
            'approvedBy',
            'footNote',
            'payableTransaction',
            'remarks',
            'receiptEntryInventoryTotalAmount',
            'receiptEntryInventoryVatAmount',
            'receiptEntryInventoryWithoutVatAmount',
        ));
        return $pdf->stream($purchaseOrder->name . '_material_receiving_report_batch_' . $selectedBatchNumber . '.pdf');
    }

    public function calculateVolume(PurchaseOrder $purchaseOrder)
    {
        $totalVolume = 0;

        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $totalVolume += round($purchaseOrderItem->sizes()->sum(DB::raw('length * width * height * total')), 3);
        }

        $purchaseOrder->volume = $totalVolume;
        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    public function calculateWeight(PurchaseOrder $purchaseOrder)
    {
        $totalWeight = 0;

        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $totalWeight += round($purchaseOrderItem->sizes()->sum(DB::raw('weight * total')));
        }

        $purchaseOrder->weight = $totalWeight;
        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::where('is_principal', 1)->whereHas('purchaseOrders');

        $suppliers->select('id')->selectRaw('name as text');

        if ($request->search) {
            $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $suppliers = $suppliers->paginate(5);

        $items = $suppliers->items();
        if ($request->page == 1) {
            $items = collect($suppliers->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function exportPurchaseOrders(Request $request)
    {
        return new PurchaseOrderExport($request);
    }
}
