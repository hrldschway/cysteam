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
use App\Models\Payable;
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
    return view('purchase_orders.show', compact('purchaseOrder'));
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

  public function purchaseOrderPrint(PurchaseOrder $purchaseOrder)
  {
    return view('purchase_orders.purchaseOrderPrint', compact('purchaseOrder'));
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

    // Optimize query with proper relationships and selective fields
    $receiptEntryInventories = ReceiptEntryInventory::select([
      'receipt_entry_inventories.id',
      'receipt_entry_inventories.item_id',
      'receipt_entry_inventories.quantity',
      'receipt_entry_inventories.purchase_price',
      'receipt_entry_inventories.batch',
      'receipt_entry_inventories.has_inventory',
      'receipt_entry_inventories.mrr_number',
      'receipt_entry_inventories.received_at'
    ])
      ->selectRaw('(receipt_entry_inventories.purchase_price * receipt_entry_inventories.quantity) as total_amount')
      ->with('item:id,name')
      ->join('purchase_order_items', 'receipt_entry_inventories.purchase_order_item_id', '=', 'purchase_order_items.id')
      ->where('purchase_order_items.purchase_order_id', $purchaseOrder->id)
      ->where('receipt_entry_inventories.batch', $selectedBatchNumber)
      ->get();

    if ($receiptEntryInventories->isEmpty()) {
      return redirect()->route('purchaseOrders.show', $purchaseOrder->id)
        ->withError('No receipt entry inventory for batch ' . $selectedBatchNumber . '.');
    }

    // Get data from session if available, otherwise use defaults or request
    $sessionData = session('mrr_print_data', []);

    $printDateTime = Carbon::now()->format('F j, Y H:i:s A');

    // Optimize company details fetch - get only needed ones in single query
    $companyDetails = CompanyDetail::select('type', 'content')
      ->whereIn('type', [
        CompanyDetailType::LOGO(),
        PurchaseOrderDetailType::PREPARED_BY(),
        PurchaseOrderDetailType::CHECKED_BY(),
        PurchaseOrderDetailType::APPROVED_BY(),
        ReceiptDetailType::FOOT_NOTE(),
      ])
      ->get()
      ->keyBy(function ($item) {
        return (string) $item->type;
      });

    $companyLogo = object_get($companyDetails->get((string) CompanyDetailType::LOGO()), 'content');

    // Use session data first, then request, then defaults
    $preparedBy = $sessionData['preparedBy'] ?? $request->preparedBy ??
      object_get($companyDetails->get((string) PurchaseOrderDetailType::PREPARED_BY()), 'content');
    $checkedBy = $sessionData['checkedBy'] ?? $request->checkedBy ??
      object_get($companyDetails->get((string) PurchaseOrderDetailType::CHECKED_BY()), 'content');
    $approvedBy = $sessionData['approvedBy'] ?? $request->approvedBy ??
      object_get($companyDetails->get((string) PurchaseOrderDetailType::APPROVED_BY()), 'content');

    $footNote = object_get($companyDetails->get((string) ReceiptDetailType::FOOT_NOTE()), 'content');

    // Pre-calculate totals to avoid multiple sum operations
    $receiptEntryInventoryTotalAmount = $receiptEntryInventories->sum('total_amount');
    $receiptEntryInventoryVatAmount = getVatAmount($receiptEntryInventoryTotalAmount);
    $receiptEntryInventoryWithoutVatAmount = $receiptEntryInventoryTotalAmount - $receiptEntryInventoryVatAmount;

    // Optimize payable transaction query
    $payableTransaction = null;
    if ($purchaseOrder->supplier_id) {
      $payable = Payable::where('partner_type', Supplier::class)
        ->where('partner_id', $purchaseOrder->supplier_id)
        ->first();

      if ($payable) {
        $payableTransaction = $payable->payableTransactions()
          ->select('id', 'payable_id', 'source_type', 'source_id', 'amount', 'balance', 'type', 'invoice_number')
          ->selectRaw("DATE_FORMAT(`due_date_at`, '%M %d, %Y') as due_date")
          ->selectRaw("DATE_FORMAT(`invoice_at`, '%M %d, %Y') as invoice_date")
          ->where('source_type', PurchaseOrder::class)
          ->where('source_id', $purchaseOrder->id)
          ->where('amount', $receiptEntryInventoryTotalAmount)
          ->first();
      }
    }

    // Optimize purchase request query - only get needed fields
    $purchaseRequest = PurchaseRequest::select('id', 'description', 'user_id')
      ->with('user:id,name')
      ->where('id', $purchaseOrder->purchase_request_id)
      ->first();

    // Use session data first, then request, then defaults
    $endUser = $sessionData['endUser'] ?? $request->endUser ?? object_get($purchaseRequest->user, 'name');
    $remarks = $sessionData['remarks'] ?? $request->remarks ?? object_get($purchaseRequest, 'description');

    // Optimize batch details query
    $batchDetails = ReceiptEntryInventory::select('bank', 'check_number', 'mrr_number', 'batch')
      ->join('purchase_order_items', 'receipt_entry_inventories.purchase_order_item_id', '=', 'purchase_order_items.id')
      ->where('purchase_order_items.purchase_order_id', $purchaseOrder->id)
      ->where('receipt_entry_inventories.batch', $selectedBatchNumber)
      ->first();

    // Clear session data after use
    session()->forget('mrr_print_data');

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
