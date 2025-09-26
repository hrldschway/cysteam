<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Models\Payable;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class MaterialReceivingReportIndex extends Component
{
    use LivewireAlert;

    public $purchaseOrderId;
    public $batchNumbers;
    public $selectedBatchNumber;
    public $signatoryTitles;
    public $remarks, $endUser;
    public $preparedBy, $checkedBy, $approvedBy;
    public $bankName, $checkNumber, $mrrNumber;

    protected function getListeners()
    {
        return [
            'setBankName',
            'setCheckNumber',
            'setMRRNumber',
            'setBatchNumber',
            'setPurchaseOrderTerms'
        ];
    }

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
            $receiptEntryInventories = ReceiptEntryInventory::select('id', 'item_id', 'quantity', 'purchase_price', 'batch', 'has_inventory', 'mrr_number')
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

    public function showBankForm($type)
    {
        $this->alert('info', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'text' => 'Bank Name',
            'onConfirmed' => 'setBankName',
            'confirmButtonText' => 'Save',
            'input' => 'text',
            'inputValue' => $this->bankName,
            'allowOutsideClick' => false,
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['type' => $type]
        ]);
    }

    public function setBankName($data)
    {
        $this->bankName = Arr::get($data, 'value');
        $type = Arr::get($data, 'data.type');
        
        $statusMessage = $type == 'create' ?
            'The Bank Name was successfully added.' :
            'The Bank Name was successfully updated.';

        ReceiptEntryInventory::whereIn(
            'purchase_order_item_id',
            PurchaseOrderItem::select('id')
                ->where('purchase_order_id', $this->purchaseOrderId)
                ->pluck('id')
        )
            ->where('batch', $this->selectedBatchNumber)
            ->update(['bank' => $this->bankName]);

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function showCheckNumberForm($type)
    {
        $this->alert('info', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'text' => 'Check Number',
            'onConfirmed' => 'setCheckNumber',
            'confirmButtonText' => 'Save',
            'input' => 'text',
            'inputValue' => $this->checkNumber,
            'allowOutsideClick' => false,
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['type' => $type]
        ]);
    }

    public function setCheckNumber($data)
    {
        $this->checkNumber = Arr::get($data, 'value');
        $type = Arr::get($data, 'data.type');
        
        $statusMessage = $type == 'create' ?
            'The Check Number was successfully added.' :
            'The Check Number was successfully updated.';

        ReceiptEntryInventory::whereIn(
            'purchase_order_item_id',
            PurchaseOrderItem::select('id')
                ->where('purchase_order_id', $this->purchaseOrderId)
                ->pluck('id')
        )
            ->where('batch', $this->selectedBatchNumber)
            ->update(['check_number' => $this->checkNumber]);

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function showMRRNumberForm($type = 'create')
    {
        $this->alert('info', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'text' => 'MRR Number',
            'onConfirmed' => 'setMRRNumber',
            'confirmButtonText' => 'Save',
            'input' => 'text',
            'inputValue' => $this->mrrNumber,
            'allowOutsideClick' => false,
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['type' => $type]
        ]);
    }

    public function setMRRNumber($data)
    {
        $this->mrrNumber = Arr::get($data, 'value');
        $type = Arr::get($data, 'data.type');
        
        $statusMessage = $type == 'create' ?
            'The MRR Number was successfully added.' :
            'The MRR Number was successfully updated.';

        ReceiptEntryInventory::whereIn(
            'purchase_order_item_id',
            PurchaseOrderItem::select('id')
                ->where('purchase_order_id', $this->purchaseOrderId)
                ->pluck('id')
        )
            ->where('batch', $this->selectedBatchNumber)
            ->update(['mrr_number' => $this->mrrNumber]);

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function showBatchNumberForm()
    {
        $this->alert('info', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'text' => 'Batch Number',
            'onConfirmed' => 'setBatchNumber',
            'confirmButtonText' => 'Save',
            'input' => 'text',
            'inputValue' => $this->selectedBatchNumber,
            'allowOutsideClick' => false,
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function setBatchNumber($data)
    {
        ReceiptEntryInventory::whereIn(
            'purchase_order_item_id',
            PurchaseOrderItem::select('id')
                ->where('purchase_order_id', $this->purchaseOrderId)
                ->pluck('id')
        )
            ->where('batch', $this->selectedBatchNumber)
            ->update(['batch' => Arr::get($data, 'value')]);
        $this->selectedBatchNumber = Arr::get($data, 'value');
        $this->batchNumbers = $this->getBatchNumbers();
    }

    public function showTermsForm()
    {
        $this->alert('info', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'text' => 'Terms',
            'onConfirmed' => 'setPurchaseOrderTerms',
            'confirmButtonText' => 'Save',
            'input' => 'text',
            'inputValue' => PurchaseOrder::select('terms')
                ->where('id', $this->purchaseOrderId)
                ->pluck('terms')->first(),
            'allowOutsideClick' => false,
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function setPurchaseOrderTerms(array $data)
    {
        $purchaseOrder = $this->getPurchaseOrder();
        $purchaseOrder->terms = Arr::get($data, 'value');
        $purchaseOrder->save();
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->batchNumbers = $this->getBatchNumbers();
        $this->selectedBatchNumber = $this->batchNumbers->first();
        if ($this->selectedBatchNumber) {
            $batchDetails = ReceiptEntryInventory::select('bank', 'check_number', 'mrr_number', 'batch')
                ->whereIn(
                    'purchase_order_item_id',
                    PurchaseOrderItem::select('id')
                        ->where('purchase_order_id', $this->purchaseOrderId)
                        ->pluck('id')
                )
                ->where('batch', $this->selectedBatchNumber)
                ->first();
            $this->bankName = object_get($batchDetails, 'bank');
            $this->checkNumber = object_get($batchDetails, 'check_number');
            $this->mrrNumber = object_get($batchDetails, 'mrr_number');
            $this->selectedBatchNumber = object_get($batchDetails, 'batch');
        }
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
