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
    return PurchaseOrder::with(['supplier', 'purchaseOrderItems.item'])
      ->find($this->purchaseOrderId);
  }

  protected function getBatchNumbers()
  {
    $batchNumbers = collect([null]);
    if ($this->purchaseOrderId) {
      try {
        $batchNumbers = ReceiptEntryInventory::select('batch')
          ->distinct()
          ->whereHas('purchaseOrderItem', function ($query) {
            $query->where('purchase_order_id', $this->purchaseOrderId);
          })
          ->pluck('batch')
          ->filter();

        if ($batchNumbers->isEmpty()) {
          $batchNumbers = collect([1]);
        }
      } catch (\Exception $e) {
        $batchNumbers = collect([1]);
      }
    }
    return $batchNumbers;
  }

  protected function getReceiptEntryInventories()
  {
    if ($purchaseOrder = $this->getPurchaseOrder()) {
      $query = ReceiptEntryInventory::select('id', 'item_id', 'quantity', 'purchase_price', 'batch', 'has_inventory', 'mrr_number', 'received_at')
        ->selectRaw('(purchase_price * quantity) as total_amount')
        ->with('item:id,name')
        ->whereHas('purchaseOrderItem', function ($query) {
          $query->where('purchase_order_id', $this->purchaseOrderId);
        });

      if ($this->selectedBatchNumber) {
        $query->where('has_inventory', true)
          ->where('batch', $this->selectedBatchNumber);
      }

      return $query->get();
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

  public function selectBatchNumber($batchNumber)
  {
    if ($batchNumber !== null && $batchNumber !== '') {
      $this->selectedBatchNumber = is_numeric($batchNumber) ? (int) $batchNumber : $batchNumber;
    } else {
      $this->selectedBatchNumber = 1;
    }

    $this->loadBatchDetails();
  }

  protected function loadBatchDetails()
  {
    if ($this->selectedBatchNumber && $this->purchaseOrderId) {
      $batchDetails = ReceiptEntryInventory::select('bank', 'check_number', 'mrr_number', 'batch')
        ->whereHas('purchaseOrderItem', function ($query) {
          $query->where('purchase_order_id', $this->purchaseOrderId);
        })
        ->where('batch', $this->selectedBatchNumber)
        ->first();

      $this->bankName = object_get($batchDetails, 'bank');
      $this->checkNumber = object_get($batchDetails, 'check_number');
      $this->mrrNumber = object_get($batchDetails, 'mrr_number');
    }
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
    try {
      $this->bankName = Arr::get($data, 'value');
      $type = Arr::get($data, 'data.type');

      if (empty($this->bankName)) {
        $this->alert('error', 'Validation Error', [
          'position' => 'center',
          'timer' => 3000,
          'toast' => false,
          'text' => 'Bank name cannot be empty.',
        ]);
        return;
      }

      $statusMessage = $type == 'create'
        ? 'The Bank Name was successfully added.'
        : 'The Bank Name was successfully updated.';

      ReceiptEntryInventory::whereHas('purchaseOrderItem', function ($query) {
        $query->where('purchase_order_id', $this->purchaseOrderId);
      })
        ->where('batch', $this->selectedBatchNumber)
        ->update(['bank' => $this->bankName]);

      $this->alert('success', '', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => $statusMessage,
      ]);
    } catch (\Exception $e) {
      $this->alert('error', 'Error', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'Failed to save bank name. Please try again.',
      ]);
    }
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

    $statusMessage = $type == 'create'
      ? 'The Check Number was successfully added.'
      : 'The Check Number was successfully updated.';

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
    $newMRR = Arr::get($data, 'value');
    $type = Arr::get($data, 'data.type');

    if (empty($newMRR)) {
      $this->alert('error', 'Validation Error', [
        'text' => 'MRR number is required.',
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
      ]);
      return;
    }

    $existingMRRs = ReceiptEntryInventory::where('mrr_number', $newMRR)
      ->where(function ($query) {
        $query
          ->whereHas('purchaseOrderItem', function ($subQuery) {
            $subQuery->where('purchase_order_id', '!=', $this->purchaseOrderId);
          })
          ->orWhere(function ($subQuery) {
            $subQuery->where('batch', '!=', $this->selectedBatchNumber)
              ->whereHas('purchaseOrderItem', function ($q) {
                $q->where('purchase_order_id', $this->purchaseOrderId);
              });
          });
      })
      ->exists();

    if ($existingMRRs) {
      $this->alert('error', 'Duplicate MRR Number', [
        'text' => "MRR number {$newMRR} already exists for this Purchase Order.",
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
      ]);
      return;
    }

    ReceiptEntryInventory::whereIn(
      'purchase_order_item_id',
      PurchaseOrderItem::select('id')
        ->where('purchase_order_id', $this->purchaseOrderId)
        ->pluck('id')
    )
      ->where('batch', $this->selectedBatchNumber)
      ->update(['mrr_number' => $newMRR]);

    $this->mrrNumber = $newMRR;

    $statusMessage = $type == 'create'
      ? 'The MRR Number was successfully added.'
      : 'The MRR Number was successfully updated.';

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
    $newBatch = (int) Arr::get($data, 'value');

    if (!$newBatch) {
      $this->alert('error', 'Validation Error', [
        'text' => 'Batch number is required.',
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
      ]);
      return;
    }

    $existingBatches = $this->getBatchNumbers()->filter(fn($batch) => $batch != $this->selectedBatchNumber);

    if ($existingBatches->contains($newBatch)) {
      $this->alert('error', 'Duplicate Batch Number', [
        'text' => "Batch number {$newBatch} already exists for this PO.",
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
      ]);
      return;
    }

    ReceiptEntryInventory::whereIn(
      'purchase_order_item_id',
      PurchaseOrderItem::select('id')
        ->where('purchase_order_id', $this->purchaseOrderId)
        ->pluck('id')
    )
      ->where('batch', $this->selectedBatchNumber)
      ->update(['batch' => $newBatch]);

    $this->selectedBatchNumber = $newBatch;
    $this->batchNumbers = $this->getBatchNumbers();

    $this->alert('success', 'Batch Number Saved', [
      'text' => "Batch number {$newBatch} has been set successfully.",
      'position' => 'center',
      'timer' => 2000,
      'toast' => false,
    ]);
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

    $this->loadBatchDetails();

    $this->signatoryTitles = collect(PurchaseOrderDetailType::getValues())->filter(function ($value) {
      return in_array($value, [
        PurchaseOrderDetailType::PREPARED_BY,
        PurchaseOrderDetailType::CHECKED_BY,
        PurchaseOrderDetailType::APPROVED_BY
      ]);
    });

    foreach ($this->signatoryTitles as $signatoryTitle) {
      if ($signatoryTitle) {
        $signatoryTitleEnum = PurchaseOrderDetailType::getValue(Str::upper(Str::replace(' ', '_', $signatoryTitle)));
        $propertyName = Str::camel(Str::replace(' ', '', $signatoryTitle));
        if ($signatoryTitleEnum) {
          $this->{$propertyName} = object_get(CompanyDetail::select('content')
            ->where('type', $signatoryTitleEnum)->first(), 'content');
        }
      }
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
