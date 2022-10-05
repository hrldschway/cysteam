<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Models\Payable;
use App\Models\PurchaseOrder;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;

class MaterialReceivingReportIndex extends Component
{
    public $purchaseOrderId;
    public $batchNumbers;
    public $selectedBatchNumber;
    public $signatoryTitles;
    public $remarks, $endUser;
    public $preparedBy, $checkedBy, $approvedBy;

    protected function getPurchaseOrder()
    {
        return PurchaseOrder::find($this->purchaseOrderId);
    }

    protected function getBatchNumbers()
    {
        $batchNumbers = collect([null]);
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->pluck('id');
            $batchNumbers = ReceiptEntryInventory::select('batch')->distinct()
                ->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
                ->pluck('batch');
        }
        return $batchNumbers;
    }

    protected function getReceiptEntryInventories()
    {
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->pluck('id');
            $receiptEntryInventories = ReceiptEntryInventory::select('id', 'item_id', 'quantity', 'purchase_price', 'batch', 'has_inventory')
                ->selectRaw('(purchase_price * quantity) as total_amount')
                ->with('item:id,name')->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
                ->get();
            if ($this->selectedBatchNumber) {
                $receiptEntryInventories = $receiptEntryInventories->where('has_inventory', true)
                    ->where('batch', $this->selectedBatchNumber);
            }
            return $receiptEntryInventories;
        }
        return collect();
    }

    protected function getReceiptEntryInventoryTotalAmount()
    {
        if ($receiptEntryInventories = $this->getReceiptEntryInventories()) {
            return $receiptEntryInventories->sum('total_amount');
        }
        return 0;
    }

    protected function getPayableTransaction()
    {
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            if ($payable = Payable::where('partner_type', Supplier::class)
                ->where('partner_id', $purchaseOrder->supplier_id)->first()
            ) {
                return $payable->payableTransactions()->select(
                    'id',
                    'payable_id',
                    'source_type',
                    'source_id',
                    'amount',
                    'balance',
                    'type',
                    'invoice_number'
                )->selectRaw("DATE_FORMAT(`due_date_at`, '%M %d, %Y') as due_date")
                    ->selectRaw("DATE_FORMAT(`invoice_at`, '%M %d, %Y') as invoice_date")
                    ->where('source_type', PurchaseOrder::class)->where('source_id', $purchaseOrder->id)
                    ->where('amount', $this->getReceiptEntryInventoryTotalAmount())->first();
            }
        }
        return null;
    }

    public function selectBatchNumber(string $batchNumber)
    {
        $this->selectedBatchNumber = (int) $batchNumber;
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->batchNumbers = $this->getBatchNumbers();
        $this->selectedBatchNumber = $this->batchNumbers->first();
        $this->signatoryTitles = collect(PurchaseOrderDetailType::getValues())->filter(function ($value) {
            return in_array($value, [
                PurchaseOrderDetailType::PREPARED_BY,
                PurchaseOrderDetailType::CHECKED_BY,
                PurchaseOrderDetailType::APPROVED_BY
            ]);
        });
        foreach ($this->signatoryTitles as $signatoryTitle) {
            $signatoryTitleEnum = PurchaseOrderDetailType::getValue(Str::upper(Str::replace(' ', '_', $signatoryTitle)));
            $this->{$signatoryTitle} = object_get(CompanyDetail::select('content')
                ->where('type', $signatoryTitleEnum)->first(), 'content');
        }
    }

    public function render()
    {
        $purchaseOrder = $this->getPurchaseOrder();
        $receiptEntryInventories = $this->getReceiptEntryInventories();
        $currentDateAndTime = Carbon::now()->format('F j, Y H:i:s A');
        $companyLogo = CompanyDetail::where('type', CompanyDetailType::LOGO())->first();
        $companyAddress = CompanyDetail::where('type', CompanyDetailType::ADDRESS())->first();
        $companyTelNo = CompanyDetail::where('type', CompanyDetailType::TELEPHONE_NO())->first();
        $companyMobileNo = CompanyDetail::where('type', CompanyDetailType::MOBILE_NO())->first();
        $companyEmailAddress = CompanyDetail::where('type', CompanyDetailType::EMAIL())->first();
        $preparedBy = CompanyDetail::where('type', PurchaseOrderDetailType::PREPARED_BY())->first();
        $checkedBy = CompanyDetail::where('type', PurchaseOrderDetailType::CHECKED_BY())->first();
        $requestedBy = CompanyDetail::where('type', PurchaseOrderDetailType::REQUESTED_BY())->first();
        $approvedBy = CompanyDetail::where('type', PurchaseOrderDetailType::APPROVED_BY())->first();
        $footNote = CompanyDetail::where('type', ReceiptDetailType::FOOT_NOTE())->first();
        $payableTransaction = $this->getPayableTransaction();
        $receiptEntryInventoryTotalAmount = $this->getReceiptEntryInventoryTotalAmount();
        $receiptEntryInventoryVatAmount = getVatAmount($receiptEntryInventoryTotalAmount);
        $receiptEntryInventoryWithoutVatAmount = $receiptEntryInventoryTotalAmount - $receiptEntryInventoryVatAmount;

        return view('livewire.purchase-orders.material-receiving-report-index', compact(
            'purchaseOrder',
            'receiptEntryInventories',
            'currentDateAndTime',
            'companyLogo',
            'companyAddress',
            'companyTelNo',
            'companyMobileNo',
            'companyEmailAddress',
            'preparedBy',
            'checkedBy',
            'requestedBy',
            'approvedBy',
            'footNote',
            'payableTransaction',
            'receiptEntryInventoryTotalAmount',
            'receiptEntryInventoryVatAmount',
            'receiptEntryInventoryWithoutVatAmount',
        ));
    }
}
