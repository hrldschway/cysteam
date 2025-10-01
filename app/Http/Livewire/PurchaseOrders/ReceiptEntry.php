<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\DocumentHistoryTypeEnum;
use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseOrderState;
use App\Exports\RemainingPurchaseOrderExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use App\Models\File;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntryInventory;
use App\Traits\GeneralInventorable;
use App\Traits\DiscountTrait;
use App\Traits\Document\ExportDocument;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptEntry extends Component
{
  use LivewireAlert, WithPagination;
  use DiscountTrait, ExportDocument, GeneralInventorable;

  protected $paginationTheme = 'bootstrap';
  protected $queryString = [
    'page' => ['except' => 1],
  ];

  public $purchaseOrderId;
  public $messageStatus;
  public $invoiceNumberStatusMessage;
  public $isFinalizable;

  public $pendingDocumentHistoryId, $completedDocumentHistoryDocumentLink, $pendingDocumentHistoryFilePath;
  public $selectedReceiptEntries = [];
  public $bulkReceiptData = [];

  protected function getListeners()
  {
    return [
      'completePurchaseOrder',
      'finalizeReceiptEntries',
      'refreshReceiptEntries',
      'refresh' => '$refresh',
      'saveFile',
      'deleteFile',
      'revertPurchaseOrder',
      'bulkSaveReceiptEntries',
      'updateReceiptEntryData'
    ];
  }

  protected function rules()
  {
    return [
      'purchaseOrder.invoice_number' => ['nullable']
    ];
  }

  protected function getPurchaseOrder()
  {
    $purchaseOrder = PurchaseOrder::find($this->purchaseOrderId);

    !$purchaseOrder && $purchaseOrder = new PurchaseOrder();

    return $purchaseOrder;
  }

  protected function checkPurchaseOrderItems(PurchaseOrder $purchaseOrder)
  {
    $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()
      ->whereNull('original_quantity')->get();

    foreach ($purchaseOrderItems as $purchaseOrderItem) {
      $purchaseOrderItem->original_quantity = $purchaseOrderItem->quantity;
      $purchaseOrderItem->save();
    }
  }

  protected function getReceiptEntries($purchaseOrderItems)
  {
    $receiptEntries = [];

    foreach ($purchaseOrderItems as $purchaseOrderItem) {
      $receiptEntries[$purchaseOrderItem->id] = $purchaseOrderItem->receiptEntry;
    }

    return $receiptEntries;
  }

  protected function isReadyForInventory(PurchaseOrder $purchaseOrder)
  {
    return !$purchaseOrder->purchaseOrderItems()
      ->whereHas('receiptEntry', function ($query) {
        $query->where('is_saved', false);
      })->exists();
  }

  protected function validateInvoiceNumber(PurchaseOrder $purchaseOrder, $value)
  {
    $this->invoiceNumberStatusMessage = 'The invoice number was added to purchase order.';

    if ($purchaseOrder->invoice_number && ($purchaseOrder->invoice_number != $value)) {
      $this->invoiceNumberStatusMessage = 'The purchase order invoice number was updated.';
    }

    if (empty($value)) {
      $this->invoiceNumberStatusMessage = 'The invoice number was removed to purchase order.';
    }
  }

  public function refreshReceiptEntries()
  {
    $this->mount($this->purchaseOrderId);
    $this->render();
  }

  public function updateReceiptEntryData($receiptEntryId, $sizeData)
  {
    $this->bulkReceiptData[$receiptEntryId] = $sizeData;
  }

  public function toggleReceiptEntrySelection($receiptEntryId)
  {
    if (in_array($receiptEntryId, $this->selectedReceiptEntries)) {
      $this->selectedReceiptEntries = array_diff($this->selectedReceiptEntries, [$receiptEntryId]);
    } else {
      $this->selectedReceiptEntries[] = $receiptEntryId;
    }
  }

  public function selectAllReceiptEntries()
  {
    $purchaseOrder = $this->getPurchaseOrder();
    // Get all unsaved receipt entries across all pages, not just current page
    $this->selectedReceiptEntries = $purchaseOrder->purchaseOrderItems()
      ->whereHas('receiptEntry', function ($query) {
        $query->where('is_saved', false);
      })
      ->with('receiptEntry')
      ->get()
      ->pluck('receiptEntry.id')
      ->filter()
      ->toArray();
  }

  public function selectCurrentPageReceiptEntries()
  {
    $purchaseOrder = $this->getPurchaseOrder();
    $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->paginate();

    $currentPageReceiptEntryIds = [];
    foreach ($purchaseOrderItems as $item) {
      if ($item->receiptEntry && !$item->receiptEntry->is_saved) {
        $currentPageReceiptEntryIds[] = $item->receiptEntry->id;
      }
    }

    // Add current page items to selection (avoid duplicates)
    $this->selectedReceiptEntries = array_unique(array_merge($this->selectedReceiptEntries, $currentPageReceiptEntryIds));
  }

  public function deselectCurrentPageReceiptEntries()
  {
    $purchaseOrder = $this->getPurchaseOrder();
    $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->paginate();

    $currentPageReceiptEntryIds = [];
    foreach ($purchaseOrderItems as $item) {
      if ($item->receiptEntry && !$item->receiptEntry->is_saved) {
        $currentPageReceiptEntryIds[] = $item->receiptEntry->id;
      }
    }

    // Remove current page items from selection
    $this->selectedReceiptEntries = array_diff($this->selectedReceiptEntries, $currentPageReceiptEntryIds);
  }

  public function getSelectedCountProperty()
  {
    return count($this->selectedReceiptEntries);
  }

  public function getTotalUnsavedCountProperty()
  {
    $purchaseOrder = $this->getPurchaseOrder();
    return $purchaseOrder->purchaseOrderItems()
      ->whereHas('receiptEntry', function ($query) {
        $query->where('is_saved', false);
      })
      ->count();
  }

  public function isReceiptEntrySelected($receiptEntryId)
  {
    return in_array($receiptEntryId, $this->selectedReceiptEntries);
  }

  public function deselectAllReceiptEntries()
  {
    $this->selectedReceiptEntries = [];
  }

  public function confirmBulkSaveReceiptEntries()
  {
    if (empty($this->selectedReceiptEntries)) {
      return $this->alert('warning', 'No Selection', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'Please select at least one receipt entry to save.',
      ]);
    }

    return $this->alert('warning', 'Bulk Save Receipt Entries', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'text' => 'Are you sure you want to save the selected receipt entries?',
      'showConfirmButton' => true,
      'onConfirmed' => 'bulkSaveReceiptEntries',
      'showCancelButton' => true,
      'onDismissed' => '',
      'confirmButtonText' => 'Yes, Save All',
      'cancelButtonText' => 'Cancel',
      'reverseButtons' => true,
    ]);
  }

  public function bulkSaveReceiptEntries()
  {
    try {
      DB::beginTransaction();

      $savedCount = 0;
      $errors = [];

      foreach ($this->selectedReceiptEntries as $receiptEntryId) {
        $receiptEntry = \App\Models\ReceiptEntry::find($receiptEntryId);

        if (!$receiptEntry || $receiptEntry->is_saved) {
          continue;
        }

        $sizeData = $this->bulkReceiptData[$receiptEntryId] ?? [];

        try {
          $this->processSingleReceiptEntry($receiptEntry, $sizeData);
          $savedCount++;
        } catch (\Exception $e) {
          $errors[] = "Error saving receipt entry {$receiptEntry->id}: " . $e->getMessage();
        }
      }

      DB::commit();

      // Clear selections after successful save
      $this->selectedReceiptEntries = [];
      $this->bulkReceiptData = [];

      if ($savedCount > 0) {
        $this->emit('refreshReceiptEntry');

        $message = $savedCount === 1
          ? '1 receipt entry was saved successfully.'
          : "{$savedCount} receipt entries were saved successfully.";

        if (!empty($errors)) {
          $message .= ' However, some entries had errors: ' . implode(', ', $errors);
        }

        return $this->alert('success', 'Bulk Save Completed', [
          'position' => 'center',
          'timer' => 5000,
          'toast' => false,
          'text' => $message,
        ]);
      } else {
        return $this->alert('error', 'Bulk Save Failed', [
          'position' => 'center',
          'timer' => 5000,
          'toast' => false,
          'text' => 'No receipt entries were saved. Errors: ' . implode(', ', $errors),
        ]);
      }
    } catch (\Exception $e) {
      DB::rollBack();

      return $this->alert('error', 'Bulk Save Failed', [
        'position' => 'center',
        'timer' => 5000,
        'toast' => false,
        'text' => 'An error occurred during bulk save: ' . $e->getMessage(),
      ]);
    }
  }

  protected function processSingleReceiptEntry($receiptEntry, $sizeData)
  {
    foreach ($sizeData as $sizeId => $sizeInfo) {
      $total = $sizeInfo['total'] ?? 0;

      if (empty($total) || !is_numeric($total)) {
        $total = 0;
      }

      // Validate the size quantity
      $this->validateReceiptEntrySize($receiptEntry, $sizeId, $total);

      $selectedSize = $receiptEntry->sizes()->where('sizes.id', $sizeId)->first();

      if ($selectedSize) {
        if ($selectedSize->pivot->total > $total) {
          $receiptEntry->received_quantity -= $selectedSize->quantity
            * ($selectedSize->pivot->total - $total);
        } elseif ($selectedSize->pivot->total < $total) {
          $receiptEntry->received_quantity += $selectedSize->quantity
            * ($total - $selectedSize->pivot->total);
        }

        $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
          - $receiptEntry->received_quantity;

        $selectedSize->pivot->total = $total;
        $selectedSize->pivot->save();
      } elseif ($sizeId === 'piece') {
        $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $total;
        $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
          - $receiptEntry->received_quantity;
      }

      $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
      $receiptEntry->purchaseOrderItem->save();
    }

    // Mark receipt entry as completed if no received quantity
    if (!$receiptEntry->received_quantity) {
      $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
      $purchaseOrderItem->state = \App\Enums\PurchaseOrderItemState::COMPLETED;
      $purchaseOrderItem->save();
    }

    $receiptEntry->is_saved = true;
    $receiptEntry->save();
  }

  protected function validateReceiptEntrySize($receiptEntry, $sizeId, $total)
  {
    if ($total < 0) {
      throw new \Exception('The received quantity must be greater or equal to zero.');
    }

    if (!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $total) && !is_numeric($total)) {
      throw new \Exception('The received quantity must be a number.');
    }

    $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
    $size = $purchaseOrderItem->sizes()->where('sizes.id', $sizeId)->first();

    if (($size && $total > $size->pivot->total)
      || ($sizeId == 'piece' && $total > $purchaseOrderItem->piece_quantity)
    ) {
      // This is just a warning, not an error - allow saving but log it
      Log::info("Receipt entry {$receiptEntry->id} has received quantity greater than ordered quantity for size {$sizeId}");
    }
  }

  public function setInvoiceNumber($value)
  {
    $purchaseOrder = $this->getPurchaseOrder();
    $this->validateInvoiceNumber($purchaseOrder, $value);
    $purchaseOrder->invoice_number = $value;
    $purchaseOrder->save();
    $this->dispatchBrowserEvent('refresh');
  }

  protected function checkIsFinalizable()
  {
    $purchaseOrder = $this->getPurchaseOrder();

    $this->isFinalizable = $purchaseOrder->receiptEntries()->where('is_saved', false)
      ->doesntExist() && !$purchaseOrder->is_finalized;
  }

  public function finalizeReceiptEntries()
  {
    $purchaseOrder = $this->getPurchaseOrder();

    if ($this->isFinalizable) {
      $this->calculatePurchaseDiscounts($purchaseOrder);

      $purchaseOrder->is_finalized = true;
      $purchaseOrder->save();

      // Refresh child components to show updated buttons
      $this->emit('refreshReceiptEntry');

      return $this->alert('success', "Finalized successfully", [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'The receipt entries were finalized.',
      ]);
    } else {
      return $this->alert('error', "Failed to finalize", [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'Unable to finalize receipt entries. Please check if the items are properly saved.',
      ]);
    }
  }

  public function confirm()
  {
    return $this->alert('warning', 'Are you sure?', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'showConfirmButton' => true,
      'onConfirmed' => 'finalizeReceiptEntries',
      'showDenyButton' => false,
      'onDenied' => '',
      'text' => 'Do you really want to finalize the receipt entries?',
      'denyButtonText' => 'No',
      'confirmButtonText' => 'Yes',
      'showCancelButton' => true,
      'onDismissed' => '',
      'cancelButtonText' => 'No',
      'reverseButtons' => true,
    ]);
  }

  public function confirmCompletePurchaseOrder()
  {
    $this->alert('info', 'Complete Purchase Order?', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'text' => 'You will not be able to make any adjustments after completion? Continue?',
      'showConfirmButton' => true,
      'onConfirmed' => 'completePurchaseOrder',
      'showCancelButton' => true,
      'onDismissed' => '',
      'reverseButtons' => true,
    ]);
  }

  public function completePurchaseOrder()
  {
    if ($purchaseOrder = $this->getPurchaseOrder()) {
      $purchaseOrder->state = PurchaseOrderState::COMPLETED;
      $purchaseOrder->save();

      $this->alert('success', 'Purchase Order', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'The purchase order is now completed.',
        'showConfirmButton' => false,
        'onConfirmed' => '',
        'showCancelButton' => false,
        'onDismissed' => '',
      ]);
    }
  }

  public function edit($fileId)
  {
    $this->alert('warning', 'Update File Name', [
      'showConfirmButton' => true,
      'position' => 'center',
      'toast' => false,
      'showCancelButton' => true,
      'reverseButtons' => true,
      'confirmButtonText' => 'Save',
      'onConfirmed' => 'saveFile',
      'input' => 'text',
      'inputLabel' => 'Amount',
      'inputValue' => object_get(File::find($fileId), 'name'),
      'allowOutsideClick' => false,
      'timer' => null,
      'data' => ['fileId' => $fileId],
    ]);
  }

  public function saveFile($data)
  {
    $file = File::firstOrNew([
      'id' => Arr::get($data, 'data.fileId')
    ]);

    $messageStatus = 'File has been created.';
    if ($file->id) {
      $messageStatus = 'File has been updated.';
    }

    $file->fill([
      'purchase_order_id' => $this->purchaseOrderId,
      'name' => Arr::get($data, 'value')
    ]);

    $file->save();

    $this->alert('success', '', [
      'position' => 'center',
      'timer' => 3000,
      'toast' => false,
      'text' => $messageStatus,
    ]);
  }

  public function delete(File $file)
  {
    $this->alert('warning', '', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'title' => 'Delete File',
      'text' => 'Are you sure you want to do this?',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteFile',
      'showCancelButton' => true,
      'onDismissed' => '',
      'confirmButtonText' => 'Delete',
      'reverseButtons' => true,
      'data' => ['file' => $file->id]
    ]);
  }

  public function deleteFile($data)
  {
    if ($file = File::find(Arr::get($data, 'data.file'))) {
      $file->delete();

      $this->alert('success', '', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'The file has been deleted.',
      ]);
    }
  }

  public function revert(PurchaseOrder $purchaseOrder)
  {
    $this->alert('warning', '', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'title' => 'Revert Completed Purchase Order',
      'text' => 'Are you sure you want to do this?',
      'showConfirmButton' => true,
      'onConfirmed' => 'revertPurchaseOrder',
      'showCancelButton' => true,
      'onDismissed' => '',
      'confirmButtonText' => 'CONFIRM',
      'reverseButtons' => true,
      'data' => ['purchaseOrder' => $purchaseOrder->id]
    ]);
  }

  public function revertPurchaseOrder($data)
  {
    if ($purchaseOrder = PurchaseOrder::find(Arr::get($data, 'data.purchaseOrder'))) {
      $hasNoReceiptEntryInventory = ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id'))
        ->doesntExist();

      $hasNoPayable = PayableTransaction::where('source_type', PurchaseOrder::class)
        ->where('source_id', $purchaseOrder->id)
        ->doesntExist();
      if ($hasNoReceiptEntryInventory && $hasNoPayable) {
        $purchaseOrder->state = PurchaseOrderState::IN_PROGRESS;
        $purchaseOrder->save();

        $this->alert('success', '', [
          'position' => 'center',
          'timer' => 3000,
          'toast' => false,
          'text' => 'The completed purchase order was successfully reverted.',
        ]);
      } else {
        $this->alert('warning', '', [
          'position' => 'center',
          'timer' => null,
          'toast' => false,
          'showCancelButton' => true,
          'cancelButtonText' => 'Close',
          'text' => 'Please note that purchase orders sent to Payables or Inventories cannot be modified or canceled after submission. Please review all details carefully before proceeding.',
        ]);
      }
    }
  }

  public function checkIfCanGenerateExport()
  {
    if ($hasRemainingQuantity = PurchaseOrderItem::selectRaw(
      '(IFNULL(SUM(receipt_entries.received_quantity), 0) - IFNULL(SUM(receipt_entry_inventories.quantity), 0)) > 0 AS has_remaining_quantity'
    )->join('receipt_entries', 'receipt_entries.purchase_order_item_id', 'purchase_order_items.id')
      ->leftJoin('receipt_entry_inventories', 'receipt_entry_inventories.receipt_entry_id', 'receipt_entries.id')
      ->where('purchase_order_id', $this->purchaseOrderId)
      ->pluck('has_remaining_quantity')
      ->first()
    ) {
      try {
        $documentHistory = $this->generateDocument(DocumentHistoryTypeEnum::REMAINING_PURCHASE_ORDER, DocumentHistoryTypeEnum::REMAINING_PURCHASE_ORDER);
        $purchaseOrderExportDispatch = (new RemainingPurchaseOrderExport)
          ->forPurchaseOrder($this->getPurchaseOrder())
          ->store($filePath = 'purchase-orders/' . Str::slug($documentHistory->name, '-', true) . '.xlsx', 'public')
          ->chain([new NotifyUserOfCompletedDocumentHistoryExport($documentHistory)]);

        $this->pendingDocumentHistoryId = $documentHistory->id;

        $this->alert('info', 'Statement of Account Export', [
          'position' => 'center',
          'timer' => 3000,
          'toast' => false,
          'text' => 'Export has now started. Please wait for a while to finish the document.',
        ]);
      } catch (\Throwable $th) {
        DB::rollBack();
        throw ($th);
      }
    } else {
      dump('no remaining quantity');
    }
  }

  public function checkPendingDocumentHistory()
  {
    if ($this->pendingDocumentHistoryId) {
      $pendingDocumentHistory = DocumentHistory::select('id', 'file_path')
        ->where('type', DocumentHistoryTypeEnum::REMAINING_PURCHASE_ORDER)
        ->where('id', $this->pendingDocumentHistoryId)->first();
      $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
      $this->completedDocumentHistoryDocumentLink = object_get($pendingDocumentHistory, 'document_link');
    }
  }

  public function mount($purchaseOrderId)
  {
    $this->purchaseOrderId = $purchaseOrderId;
  }

  public function render()
  {
    $purchaseOrder = $this->getPurchaseOrder();

    $this->checkPurchaseOrderItems($purchaseOrder);

    $isReadyForInventory = $this->isReadyForInventory($purchaseOrder);

    $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->paginate();

    $receiptEntries = $this->getReceiptEntries($purchaseOrderItems);

    $this->checkIsFinalizable();

    $isCompleted = $purchaseOrder->purchaseOrderItems()
      ->where('state', PurchaseOrderItemState::IN_PROGRESS)->doesntExist();

    $supportingFiles = File::select('id', 'name', 'url', 'data')
      ->where('file_id', $purchaseOrder->id)
      ->where('file_type', get_class($purchaseOrder))
      ->get();

    $supportingFiles->map(function ($file) {
      if (is_string($file->data)) {
        $file->data = json_decode($file->data, true);
      } elseif (!is_array($file->data)) {
        $file->data = [];
      }
      return $file;
    });

    $hasNoReceiptEntryInventory = ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id'))
      ->doesntExist();

    $hasNoPayable = PayableTransaction::where('source_type', PurchaseOrder::class)
      ->where('source_id', $purchaseOrder->id)
      ->doesntExist();

    return view('livewire.purchase-orders.receipt-entry', compact(
      'isCompleted',
      'purchaseOrder',
      'purchaseOrderItems',
      'receiptEntries',
      'isReadyForInventory',
      'supportingFiles',
      'hasNoReceiptEntryInventory',
      'hasNoPayable'
    ))->with('selectedReceiptEntries', $this->selectedReceiptEntries);
  }
}
