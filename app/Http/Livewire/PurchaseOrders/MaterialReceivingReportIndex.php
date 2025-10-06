<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntryInventory;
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

  // Cache properties to avoid repeated queries
  protected $purchaseOrder;
  protected $receiptEntryInventoriesCache = [];
  protected $companyDetails;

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

  public function printReport()
  {
    // Store the data in session to avoid URL exposure
    session([
      'mrr_print_data' => [
        'purchaseOrderId' => $this->purchaseOrderId,
        'batchNumber' => $this->selectedBatchNumber,
        'remarks' => $this->remarks,
        'endUser' => $this->endUser,
        'preparedBy' => $this->preparedBy,
        'checkedBy' => $this->checkedBy,
        'approvedBy' => $this->approvedBy,
      ]
    ]);

    // Use JavaScript to open in new tab to avoid losing current page state
    $this->dispatchBrowserEvent('open-print-window', [
      'url' => route('purchaseOrders.printMaterialReceivingReport', [
        'purchaseOrder' => $this->purchaseOrderId,
        'batchNumber' => $this->selectedBatchNumber
      ])
    ]);
  }

  protected function getPurchaseOrder()
  {
    if (!$this->purchaseOrder) {
      $this->purchaseOrder = PurchaseOrder::with(['supplier', 'purchaseOrderItems.item'])
        ->find($this->purchaseOrderId);
    }
    return $this->purchaseOrder;
  }

  protected function getCompanyDetails()
  {
    if (!$this->companyDetails) {
      // Cache all company details in one query to avoid multiple database hits
      $this->companyDetails = CompanyDetail::whereIn('type', [
        CompanyDetailType::LOGO(),
        CompanyDetailType::ADDRESS(),
        CompanyDetailType::TELEPHONE_NO(),
        CompanyDetailType::MOBILE_NO(),
        CompanyDetailType::EMAIL(),
        PurchaseOrderDetailType::PREPARED_BY(),
        PurchaseOrderDetailType::CHECKED_BY(),
        PurchaseOrderDetailType::REQUESTED_BY(),
        PurchaseOrderDetailType::APPROVED_BY(),
        ReceiptDetailType::FOOT_NOTE(),
      ])->get()->keyBy(function ($item) {
        return (string) $item->type;
      });
    }
    return $this->companyDetails;
  }

  protected function getBatchNumbers()
  {
    if (!$this->batchNumbers || $this->batchNumbers->isEmpty()) {
      if ($this->purchaseOrderId) {
        try {
          $batchNumbers = ReceiptEntryInventory::select('batch')
            ->distinct()
            ->whereHas('purchaseOrderItem', function ($query) {
              $query->where('purchase_order_id', $this->purchaseOrderId);
            })
            ->pluck('batch')
            ->filter();

          $this->batchNumbers = $batchNumbers->isEmpty() ? collect([1]) : $batchNumbers;
        } catch (\Exception $e) {
          $this->batchNumbers = collect([1]);
        }
      } else {
        $this->batchNumbers = collect([null]);
      }
    }
    return $this->batchNumbers;
  }

  protected function getReceiptEntryInventories()
  {
    // Cache the results to avoid repeated queries
    $cacheKey = "receipt_entries_{$this->purchaseOrderId}_{$this->selectedBatchNumber}";

    if (!isset($this->receiptEntryInventoriesCache[$cacheKey])) {

      if ($purchaseOrder = $this->getPurchaseOrder()) {
        $query = ReceiptEntryInventory::select([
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
          ->where('purchase_order_items.purchase_order_id', $this->purchaseOrderId);

        if ($this->selectedBatchNumber) {
          $query->where('receipt_entry_inventories.has_inventory', true)
            ->where('receipt_entry_inventories.batch', $this->selectedBatchNumber);
        }

        $this->receiptEntryInventoriesCache[$cacheKey] = $query->get();
      } else {
        $this->receiptEntryInventoriesCache[$cacheKey] = collect();
      }
    }

    return $this->receiptEntryInventoriesCache[$cacheKey];
  }

  protected function getReceiptEntryInventoryTotalAmount()
  {
    static $cachedTotal = null;
    static $lastBatch = null;

    // Only recalculate if batch changed
    if ($cachedTotal === null || $lastBatch !== $this->selectedBatchNumber) {
      if ($receiptEntryInventories = $this->getReceiptEntryInventories()) {
        $cachedTotal = $receiptEntryInventories->sum('total_amount');
        $lastBatch = $this->selectedBatchNumber;
      } else {
        $cachedTotal = 0;
      }
    }

    return $cachedTotal;
  }

  protected function getPayableTransaction()
  {
    static $cachedTransaction = null;
    static $lastAmount = null;

    $currentAmount = $this->getReceiptEntryInventoryTotalAmount();

    // Only query if amount changed
    if ($cachedTransaction === null || $lastAmount !== $currentAmount) {
      if ($purchaseOrder = $this->getPurchaseOrder()) {
        $payable = \App\Models\Payable::where('partner_type', \App\Models\Supplier::class)
          ->where('partner_id', $purchaseOrder->supplier_id)->first();

        if ($payable) {
          $cachedTransaction = $payable->payableTransactions()
            ->select('id', 'payable_id', 'source_type', 'source_id', 'amount', 'balance', 'type', 'invoice_number')
            ->selectRaw("DATE_FORMAT(`due_date_at`, '%M %d, %Y') as due_date")
            ->selectRaw("DATE_FORMAT(`invoice_at`, '%M %d, %Y') as invoice_date")
            ->where('source_type', \App\Models\PurchaseOrder::class)
            ->where('source_id', $purchaseOrder->id)
            ->where('amount', $currentAmount)
            ->first();
        } else {
          $cachedTransaction = null;
        }
        $lastAmount = $currentAmount;
      }
    }

    return $cachedTransaction;
  }

  // Clear cache when batch changes
  public function selectBatchNumber($batchNumber)
  {
    if ($batchNumber !== null && $batchNumber !== '') {
      $this->selectedBatchNumber = is_numeric($batchNumber) ? (int) $batchNumber : $batchNumber;
    } else {
      $this->selectedBatchNumber = 1;
    }

    // Clear cache when batch changes
    $this->receiptEntryInventoriesCache = [];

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

    // Use cached company details instead of individual queries
    $companyDetails = $this->getCompanyDetails();

    foreach ($this->signatoryTitles as $signatoryTitle) {
      if ($signatoryTitle) {
        $signatoryTitleEnum = PurchaseOrderDetailType::getValue(Str::upper(Str::replace(' ', '_', $signatoryTitle)));
        $propertyName = Str::camel(Str::replace(' ', '', $signatoryTitle));
        if ($signatoryTitleEnum) {
          $this->{$propertyName} = object_get($companyDetails->get((string) $signatoryTitleEnum), 'content');
        }
      }
    }
  }

  public function render()
  {
    $purchaseOrder = $this->getPurchaseOrder();
    $receiptEntryInventories = $this->getReceiptEntryInventories();
    $currentDateAndTime = Carbon::now()->format('F j, Y H:i:s A');

    // Use cached company details instead of multiple queries
    $companyDetails = $this->getCompanyDetails();
    $companyLogo = $companyDetails->get((string) CompanyDetailType::LOGO());
    $companyAddress = $companyDetails->get((string) CompanyDetailType::ADDRESS());
    $companyTelNo = $companyDetails->get((string) CompanyDetailType::TELEPHONE_NO());
    $companyMobileNo = $companyDetails->get((string) CompanyDetailType::MOBILE_NO());
    $companyEmailAddress = $companyDetails->get((string) CompanyDetailType::EMAIL());
    $preparedBy = $companyDetails->get((string) PurchaseOrderDetailType::PREPARED_BY());
    $checkedBy = $companyDetails->get((string) PurchaseOrderDetailType::CHECKED_BY());
    $requestedBy = $companyDetails->get((string) PurchaseOrderDetailType::REQUESTED_BY());
    $approvedBy = $companyDetails->get((string) PurchaseOrderDetailType::APPROVED_BY());
    $footNote = $companyDetails->get((string) ReceiptDetailType::FOOT_NOTE());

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
