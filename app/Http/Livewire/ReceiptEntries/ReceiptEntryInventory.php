<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Helpers\AttributeAccessorHelper;
use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory as ModelsReceiptEntryInventory;
use App\Services\Purchases\ReceiptEntryInventoryService;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntryInventory extends ModalComponent
{
  use WithPagination;
  use HistoryTrait;
  use GeneralInventorable;

  protected $paginationTheme = 'bootstrap';

  private const DATE_FORMAT_INPUT = 'm/d/Y';
  private const DATE_FORMAT_DB = 'Y-m-d';

  public $receiptEntryId;
  public $quantity;
  public $free_quantity;
  public $warehouse_id;
  public $purchase_date;
  public $receivedAt;
  public $lot_number;
  public $expiration_at;
  public $isLate;
  public $sellingPrice, $sellingPriceWithTax;

  private $receiptEntry;
  private $remainingQuantity;

  protected function rules()
  {
    return [
      'quantity' => [
        'required',
        'numeric',
        'min:0.01', // Must be greater than 0
        'lte:' . $this->getRemainingQuantity()
      ],
      'free_quantity' => [
        'nullable',
        'numeric',
        'min:0.01'
      ],
      'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
      'purchase_date' => ['required', 'date_format:' . self::DATE_FORMAT_INPUT],
      'receivedAt' => ['required', 'date_format:' . self::DATE_FORMAT_INPUT],
      'lot_number' => ['nullable', 'string'],
      'expiration_at' => ['nullable', 'date_format:' . self::DATE_FORMAT_INPUT],
      'sellingPrice' => ['required', 'numeric', 'gt:0']
    ];
  }

  /**
   * Custom validation messages
   */
  protected function messages()
  {
    return [
      'quantity.required' => 'The quantity field is required.',
      'quantity.min' => 'The quantity must be greater than 0.',
      'free_quantity.min' => 'The free quantity must be greater than 0.',
    ];
  }

  /**
   * Handle property updates
   */
  public function updated($propertyName)
  {
    // Clear validation errors when user starts typing in quantity fields
    if (in_array($propertyName, ['quantity', 'free_quantity'])) {
      $this->resetErrorBag($propertyName);
    }
  }
  /**
   * Get the remaining quantity for validation
   */
  private function getRemainingQuantity(): float
  {
    if ($this->remainingQuantity === null) {
      $receiptEntry = $this->getReceiptEntry();
      $this->remainingQuantity = $this->isLate
        ? $receiptEntry->remaining_quantity_without_batch_and_inventory
        : $receiptEntry->remaining_quantity;
    }

    return $this->remainingQuantity;
  }

  protected function recalculateUnitPurchasePrice()
  {
    $receiptEntry = $this->getReceiptEntry();
    $unitPrice = AttributeAccessorHelper::divnum($receiptEntry->total_cost, $receiptEntry->receiptEntryInventories->sum('quantity'));
    foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
      $receiptEntryInventory->purchase_price = $unitPrice;
      $receiptEntryInventory->save();
    }
  }

  public static function modalMaxWidth(): string
  {
    return '7xl';
  }

  public function updatedSellingPrice($value)
  {
    $this->sellingPriceWithTax = round(applyTax(floatval($value)), 2);
  }

  public function getReceiptEntry()
  {
    if ($this->receiptEntry === null) {
      $this->receiptEntry = ReceiptEntry::find($this->receiptEntryId);
    }
    return $this->receiptEntry;
  }

  /**
   * Format date from input format to database format
   */
  private function formatDateForDatabase(?string $date): ?string
  {
    return $date
      ? Carbon::createFromFormat(self::DATE_FORMAT_INPUT, $date)->format(self::DATE_FORMAT_DB)
      : null;
  }

  /**
   * Get formatted dates for database storage
   */
  private function getFormattedDates(): array
  {
    return [
      'purchase_date' => $this->formatDateForDatabase($this->purchase_date),
      'expiration_at' => $this->formatDateForDatabase($this->expiration_at),
      'received_at' => $this->formatDateForDatabase($this->receivedAt)
    ];
  }

  public function getReceiptEntryInventory()
  {
    $formattedDates = $this->getFormattedDates();

    return $this->createReceiptEntryInventory($formattedDates);
  }

  /**
   * Create a new ReceiptEntryInventory model with current data
   */
  private function createReceiptEntryInventory(array $formattedDates): ModelsReceiptEntryInventory
  {
    $receiptEntry = $this->getReceiptEntry();

    return new ModelsReceiptEntryInventory([
      'receipt_entry_id' => $receiptEntry->id,
      'item_id' => $receiptEntry->item_id,
      'purchase_order_item_id' => $receiptEntry->purchase_order_item_id,
      'purchase_price' => $receiptEntry->cost_per_unit,
      'user_id' => auth()->id(),
      'quantity' => $this->quantity,
      'free_quantity' => $this->free_quantity,
      'warehouse_id' => $this->warehouse_id, // Now properly handles null values
      'purchase_date' => $formattedDates['purchase_date'],
      'received_at' => $formattedDates['received_at'],
      'lot_number' => $this->lot_number,
      'expiration_at' => $formattedDates['expiration_at']
    ]);
  }

  /**
   * Sanitize input data to convert empty strings to null for nullable fields
   */
  private function sanitizeInputData(): void
  {
    // Convert empty string warehouse_id to null
    if (empty($this->warehouse_id) || $this->warehouse_id === '0') {
      $this->warehouse_id = null;
    } else {
      // Ensure warehouse_id is an integer when not null
      $this->warehouse_id = (int) $this->warehouse_id;
    }

    // Convert empty string fields to null for optional fields
    if (empty($this->lot_number)) {
      $this->lot_number = null;
    }

    if (empty($this->expiration_at)) {
      $this->expiration_at = null;
    }

    // Handle quantity fields - convert empty strings to null but preserve 0 values for validation
    if ($this->quantity === '' || $this->quantity === null) {
      $this->quantity = null;
    }

    if ($this->free_quantity === '' || $this->free_quantity === null) {
      $this->free_quantity = null;
    }
  }

  public function saveReceiptEntryInventory()
  {
    // Sanitize input data before validation
    $this->sanitizeInputData();

    // Run standard validation
    $this->validate();

    try {
      DB::transaction(function () {
        $receiptEntryInventory = $this->getReceiptEntryInventory();
        $freeQuantity = $receiptEntryInventory->free_quantity;

        // Save regular quantity inventory
        if ($receiptEntryInventory->quantity > 0) {
          $this->saveRegularInventory($receiptEntryInventory);
        }

        // Save free quantity inventory
        if ($freeQuantity > 0) {
          $this->saveFreeInventory($receiptEntryInventory, $freeQuantity);
        }

        $this->resetFormFields();
      });

      $this->emitTo('purchase-orders.receipt-entry', 'refreshReceiptEntries');
      session()->flash('success', 'Receipt entry inventory saved successfully.');
    } catch (\Exception $e) {
      session()->flash('error', 'Failed to save receipt entry inventory: ' . $e->getMessage());
      Log::error('Receipt Entry Inventory Save Error: ' . $e->getMessage(), [
        'receiptEntryId' => $this->receiptEntryId,
        'quantity' => $this->quantity,
        'free_quantity' => $this->free_quantity
      ]);
    }
  }

  /**
   * Save regular inventory entry
   */
  private function saveRegularInventory(ModelsReceiptEntryInventory $receiptEntryInventory): void
  {
    $inventory = clone $receiptEntryInventory;
    unset($inventory->free_quantity);
    $inventory->save();
    $inventory->user()->associate(auth()->id())->save();
  }

  /**
   * Save free inventory entry with adjusted purchase price
   */
  private function saveFreeInventory(ModelsReceiptEntryInventory $receiptEntryInventory, float $freeQuantity): void
  {
    $freeInventory = clone $receiptEntryInventory;
    $freeInventory->quantity = $freeQuantity;
    $freeInventory->purchase_price = $this->calculateFreeInventoryPrice($receiptEntryInventory, $freeQuantity);
    $freeInventory->is_free = true;
    unset($freeInventory->free_quantity);
    $freeInventory->save();
    $freeInventory->user()->associate(auth()->id())->save();
  }

  /**
   * Calculate purchase price for free inventory
   */
  private function calculateFreeInventoryPrice(ModelsReceiptEntryInventory $receiptEntryInventory, float $freeQuantity): float
  {
    if (!$receiptEntryInventory->quantity) {
      return $receiptEntryInventory->purchase_price / $freeQuantity;
    }

    return ($receiptEntryInventory->quantity * $receiptEntryInventory->purchase_price)
      / ($receiptEntryInventory->quantity + $freeQuantity);
  }

  /**
   * Reset form fields after successful save
   */
  private function resetFormFields(): void
  {
    $this->reset([
      'quantity',
      'free_quantity',
      'warehouse_id',
      'lot_number',
      'expiration_at',
    ]);

    $today = Carbon::today()->format(self::DATE_FORMAT_INPUT);
    $this->purchase_date = $today;
    $this->receivedAt = $today;
    $this->dispatchBrowserEvent('reset-warehouse-select');
  }

  public function removeReceiptEntryInventory(ModelsReceiptEntryInventory $receiptEntryInventory)
  {
    $receiptEntryInventory->history()->delete();
    $receiptEntryInventory->delete();
  }

  public function saveReceiptEntryInventories(ReceiptEntryInventoryService $receiptEntryInventoryService)
  {
    $receiptEntry = $this->getReceiptEntry();

    if (!$this->validateReceiptEntryQuantity($receiptEntry)) {
      return;
    }

    try {
      DB::transaction(function () use ($receiptEntryInventoryService, $receiptEntry) {
        $receiptEntryInventoryService->saveReceiptEntryInventoryToInventories(
          $receiptEntry,
          $this->sellingPrice,
          $this->isLate
        );
      });

      session()->flash('status', 'The receipt entry inventories were successfully inserted to inventory!');
      $this->closeModal();
      $this->emit('refreshReceiptEntry', $receiptEntry->id);

      return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchase_order_id);
    } catch (\Throwable $th) {
      session()->flash('error', 'Failed to save receipt entry inventories: ' . $th->getMessage());
      Log::error('Receipt Entry Inventories Save Error: ' . $th->getMessage(), [
        'receiptEntryId' => $receiptEntry->id,
        'sellingPrice' => $this->sellingPrice,
        'isLate' => $this->isLate
      ]);
      throw $th;
    }
  }

  /**
   * Validate receipt entry quantity before saving
   */
  private function validateReceiptEntryQuantity(ReceiptEntry $receiptEntry): bool
  {
    if (!$receiptEntry->is_received_quantity_equals_not_free_inventory_quantity && !$this->isLate) {
      session()->flash('error', 'The total quantity of draft receipt entry inventory is not equal to receipt entry received quantity.');
      return false;
    }
    return true;
  }

  public function mount($receiptEntryId, $isLate = false)
  {
    $this->receiptEntryId = $receiptEntryId;
    $this->isLate = $isLate;

    $this->initializeDates();
    $this->initializeSellingPrice();
  }

  /**
   * Initialize date fields with today's date in MM/DD/YYYY format
   */
  private function initializeDates(): void
  {
    $today = Carbon::today()->format(self::DATE_FORMAT_INPUT);
    $this->purchase_date = $today;
    $this->receivedAt = $today;
  }

  /**
   * Initialize selling price from the associated item
   */
  private function initializeSellingPrice(): void
  {
    $receiptEntry = $this->getReceiptEntry();
    $this->sellingPrice = $receiptEntry->item->price ?? 0;
    $this->sellingPriceWithTax = round(applyTax($this->sellingPrice), 2);
  }

  public function render()
  {
    $receiptEntry = $this->getReceiptEntry();

    $item = $receiptEntry->item;

    $receiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
      ->whereNull('batch')->where('has_inventory', false)->where('is_free', false)->latest()
      ->paginate(4, ['*'], 'receipt_entry_inventory_page');

    $freeReceiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
      ->whereNull('batch')->where('has_inventory', false)->where('is_free', true)->latest()
      ->paginate(4, ['*'], 'free_receipt_entry_inventory_page');

    return view('livewire.receipt-entries.receipt-entry-inventory', compact(
      'receiptEntry',
      'item',
      'receiptEntryInventories',
      'freeReceiptEntryInventories'
    ));
  }
}
