<?php

namespace App\Http\Livewire\PurchaseRequestItems;

use App\Enums\ItemType;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Size;
use App\Models\SupplierItem;
use App\Services\CartItemInventoryService;
use App\Services\InventoryWithdrawalService;
use AttributeAccessor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

/**
 * Purchase Request Items Form Component
 * 
 * Handles the creation and editing of purchase request items with support for
 * multiple sizes, quantities, and supplier pricing with discounts.
 * 
 * @package App\Http\Livewire\PurchaseRequestItems
 */
class Form extends ModalComponent
{
  use LivewireAlert;

  /** @var int|null The ID of the purchase request */
  public $purchaseRequestId;

  /** @var int|null The ID of the purchase request item being edited (null for new items) */
  public $purchaseRequestItemId;

  /** @var int|null The selected item ID */
  public $selectedItem;

  /** @var int|null The selected supplier ID */
  public $selectedSupplier;

  /** @var float The discount rate as a percentage (0-100) */
  public $discountRate = 0;

  /** @var float The flat discount amount */
  public $discount = 0;

  /** @var float The final price after discount */
  public $discountedPrice = 0;

  /** @var bool Whether discount is applied as rate (true) or flat amount (false) */
  public $isDiscountRate = false;

  /** @var float The quantity in pieces */
  public $quantityByPiece = 0;

  /** @var float The total calculated quantity including all sizes */
  public $totalQuantity = 0;

  /** @var float The supplier's price for the item */
  public $supplierItemPrice = 0;

  /** @var array Collection of supplier items for the selected item */
  public $supplierItems = [];

  /** @var array Available sizes for the selected item */
  public $sizes = [];

  /** @var array Selected sizes with their quantities */
  public $selectedSizes = [];

  /** @var int|null The selected supplier item ID */
  public $selectedSupplierItemId;

  /** @var array Item sizes from the supplier item */
  public $itemSizes = [];

  /**
   * Get the validation rules for the form
   *
   * @return array<string, array<string>>
   */
  public function rules(): array
  {
    return [
      'selectedItem' => ['required', 'exists:items,id'],
      'discountRate' => ['required', 'numeric', 'between:0,100'],
      'discount' => ['required', 'numeric', 'min:0'],
      'discountedPrice' => ['required', 'numeric', 'min:0'],
      'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
      'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
    ];
  }

  /**
   * Custom validation attribute names
   *
   * @var array<string, string>
   */
  protected $validationAttributes = [
    'selectedItem' => 'item',
  ];

  /**
   * Calculate the discounted price based on discount type
   *
   * @return void
   */
  protected function calculateDiscountedPrice(): void
  {
    $supplierPrice = (float) $this->supplierItemPrice;

    if ($this->isDiscountRate) {
      $discountAmount = ((float) $this->discountRate / 100) * $supplierPrice;
      $this->discountedPrice = $supplierPrice - $discountAmount;
    } else {
      $this->discountedPrice = $supplierPrice - (float) $this->discount;
    }

    // Ensure discounted price is never negative
    $this->discountedPrice = max(0, $this->discountedPrice);
  }

  /**
   * Get and set the discount rate from existing purchase request item or supplier item
   *
   * @return void
   */
  protected function getDiscountRate(): void
  {
    $purchaseRequestItem = $this->purchaseRequestItemId
      ? PurchaseRequestItem::find($this->purchaseRequestItemId)
      : null;

    if (
      $purchaseRequestItem
      && $purchaseRequestItem->item_id == $this->selectedItem
      && $purchaseRequestItem->supplier_id == $this->selectedSupplier
    ) {
      $this->discountRate = (float) $purchaseRequestItem->discount_rate;
      $this->discount = (float) $purchaseRequestItem->discount;
    } else {
      $supplierItem = SupplierItem::where('item_id', $this->selectedItem)
        ->where('supplier_id', $this->selectedSupplier)
        ->first();

      if ($supplierItem) {
        $this->discountRate = (float) $supplierItem->discount_rate;
        $this->discount = (float) $supplierItem->discount;
      }
    }
  }

  /**
   * Calculate total quantity from all selected sizes and pieces
   *
   * @return void
   */
  protected function calculateTotalQuantity(): void
  {
    $totalQuantity = 0;

    foreach ($this->selectedSizes as $selectedSize) {
      $size = Size::find($selectedSize['id']);
      if ($size) {
        $sizeQuantity = (float) ($size->quantity ?? 0);
        $selectedTotal = (float) ($selectedSize['total'] ?? 0);
        $totalQuantity += $sizeQuantity * $selectedTotal;
      }
    }

    $totalQuantity += (float) $this->quantityByPiece;
    $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);
  }

  /**
   * Validate property when it's updated
   *
   * @param string $propertyName
   * @return void
   */
  public function updated(string $propertyName): void
  {
    $this->validateOnly($propertyName);
  }

  /**
   * Handle when selected item is updated
   *
   * @param int|string|null $value
   * @return void
   */
  public function updatedSelectedItem($value): void
  {
    if (!$value) {
      return;
    }

    $supplierItem = SupplierItem::whereItemId($value)
      ->when($this->selectedSupplier, function ($query) {
        return $query->whereSupplierId($this->selectedSupplier);
      })
      ->orderBy('price')
      ->first();

    if ($supplierItem && $supplierItem->item) {
      $this->itemSizes = $supplierItem->item->sizes;
      $this->selectedSupplier = $supplierItem->supplier_id;
      $this->supplierItemPrice = (float) $supplierItem->price;
      $this->isDiscountRate = (bool) $supplierItem->is_discount_rate;
      $this->getDiscountRate();
      $this->calculateDiscountedPrice();
      $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
      $this->selectedSupplierItemId = $supplierItem->id;
    }
  }

  /**
   * Handle when selected supplier is updated
   *
   * @param int|string|null $value
   * @return void
   */
  public function updatedSelectedSupplier($value): void
  {
    if (!$value || !$this->selectedItem) {
      return;
    }

    $supplierItem = SupplierItem::whereItemId($this->selectedItem)
      ->whereSupplierId($this->selectedSupplier)
      ->first();

    if ($supplierItem && $supplierItem->item) {
      $this->isDiscountRate = (bool) $supplierItem->is_discount_rate;
      $this->supplierItemPrice = (float) $supplierItem->price;
      $this->getDiscountRate();
      $this->calculateDiscountedPrice();
      $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
      $this->selectedSupplierItemId = $supplierItem->id;
    }
  }

  /**
   * Handle when quantity by piece is updated
   *
   * @return void
   */
  public function updatedQuantityByPiece(): void
  {
    $this->calculateTotalQuantity();
  }

  /**
   * Get the modal maximum width
   *
   * @return string
   */
  public static function modalMaxWidth(): string
  {
    return '7xl';
  }

  /**
   * Add a size to the selected sizes array
   *
   * @param int|string $size
   * @return void
   */
  public function addSelectedSize($size): void
  {
    if (!$size) {
      return;
    }

    $sizeKey = (string) $size;
    $doesExists = array_key_exists($sizeKey, $this->selectedSizes);

    if ($doesExists) {
      $this->selectedSizes[$sizeKey]['total'] += 1;
    } else {
      $this->selectedSizes[$sizeKey] = [
        'id' => $size,
        'total' => 1,
      ];
    }

    $this->calculateTotalQuantity();
  }

  /**
   * Decrease the quantity of a selected size
   *
   * @param int|string $size
   * @return void
   */
  public function decreaseSelectedSize($size): void
  {
    if ($size === 'piece') {
      if ($this->quantityByPiece > 0 && $this->totalQuantity > 0) {
        $this->quantityByPiece = max(0, $this->quantityByPiece - 1);
      }
    } else {
      $sizeKey = (string) $size;
      if (isset($this->selectedSizes[$sizeKey]) && $this->selectedSizes[$sizeKey]['total'] > 0) {
        $this->selectedSizes[$sizeKey]['total'] = max(0, $this->selectedSizes[$sizeKey]['total'] - 1);
      }
    }

    $this->calculateTotalQuantity();
  }

  /**
   * Increase the quantity of a selected size
   *
   * @param int|string $size
   * @return void
   */
  public function increaseSelectedSize($size): void
  {
    if ($size === 'piece') {
      $this->quantityByPiece += 1;
    } else {
      $sizeKey = (string) $size;
      if (isset($this->selectedSizes[$sizeKey])) {
        $this->selectedSizes[$sizeKey]['total'] += 1;
      } else {
        $this->selectedSizes[$sizeKey] = [
          'id' => $size,
          'total' => 1,
        ];
      }
    }

    $this->calculateTotalQuantity();
  }

  /**
   * Manually set the quantity for a selected size
   *
   * @param mixed $totalValue
   * @param int|string $size
   * @return void
   */
  public function manualSelectedSize($totalValue, $size): void
  {
    $value = (float) $totalValue;

    if ($size === 'piece') {
      $this->quantityByPiece = max(0, $value);
    } else {
      $sizeKey = (string) $size;
      if (isset($this->selectedSizes[$sizeKey])) {
        $this->selectedSizes[$sizeKey]['total'] = max(0, $value);
      } else {
        $this->selectedSizes[$sizeKey] = [
          'id' => $size,
          'total' => max(0, $value),
        ];
      }
    }

    $this->calculateTotalQuantity();
  }

  /**
   * Remove a size from the selected sizes
   *
   * @param int|string $size
   * @return void
   */
  public function detachSize($size): void
  {
    $sizeKey = (string) $size;
    unset($this->selectedSizes[$sizeKey]);
    $this->calculateTotalQuantity();
  }

  /**
   * Save the purchase request item
   *
   * @return void
   */
  public function save(): void
  {
    $this->validate();

    if ($this->totalQuantity <= 0) {
      $this->alert('warning', '', [
        'position' => 'center',
        'timer' => null,
        'toast' => false,
        'title' => 'Cannot Proceed',
        'text' => 'The total quantity must be greater than 0.',
        'showConfirmButton' => true,
        'onDismissed' => '',
        'confirmButtonText' => 'Okay',
      ]);
      return;
    }

    try {
      $purchaseRequestItem = $this->purchaseRequestItemId
        ? PurchaseRequestItem::find($this->purchaseRequestItemId)
        : new PurchaseRequestItem();

      if (!$purchaseRequestItem) {
        $purchaseRequestItem = new PurchaseRequestItem();
      }

      $purchaseRequestItem->fill([
        'item_id' => $this->selectedItem,
        'supplier_id' => $this->selectedSupplier,
        'supplier_item_id' => $this->selectedSupplierItemId,
        'purchase_request_id' => $this->purchaseRequestId,
        'price' => $this->supplierItemPrice,
        'discount_rate' => $this->discountRate,
        'discount' => $this->discount,
        'discounted_price' => $this->discountedPrice,
        'quantity' => $this->totalQuantity,
      ]);

      $purchaseRequestItem->save();

      $this->syncSelectedSizes($purchaseRequestItem);

      $this->closeModal();
      $this->emitTo('purchase-requests.details', 'refresh');
      $this->emitTo('purchase-request-items.index', 'refresh');

      $this->alert('success', '', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'The purchase request item was successfully saved.',
      ]);
    } catch (\Exception $e) {
      $this->alert('error', '', [
        'position' => 'center',
        'timer' => null,
        'toast' => false,
        'title' => 'Error',
        'text' => 'An error occurred while saving the purchase request item.',
        'showConfirmButton' => true,
        'confirmButtonText' => 'Okay',
      ]);
    }
  }

  /**
   * Sync selected sizes with the purchase request item
   *
   * @param PurchaseRequestItem $purchaseRequestItem
   * @return void
   */
  private function syncSelectedSizes(PurchaseRequestItem $purchaseRequestItem): void
  {
    foreach ($this->selectedSizes as $selectedSize) {
      $currentSize = Size::find($selectedSize['id']);

      if (!$currentSize) {
        continue;
      }

      $attachedSize = $purchaseRequestItem->sizes()
        ->where('sizes.id', $currentSize->id)
        ->first();

      if ($attachedSize) {
        $attachedSize->pivot->total = $selectedSize['total'];
        $attachedSize->pivot->save();
      } else {
        $purchaseRequestItem->sizes()->attach($currentSize, [
          'total' => $selectedSize['total']
        ]);
      }
    }

    // Remove sizes that are no longer selected
    $detachedSizes = $purchaseRequestItem->sizes()
      ->whereNotIn('sizes.id', array_keys($this->selectedSizes))
      ->get();

    foreach ($detachedSizes as $detachSize) {
      $purchaseRequestItem->sizes()->detach($detachSize);
    }
  }

  /**
   * Mount the component with initial data
   *
   * @param int $purchaseRequestId
   * @param int|null $purchaseRequestItemId
   * @return void
   */
  public function mount(int $purchaseRequestId, ?int $purchaseRequestItemId = null): void
  {
    $purchaseRequest = PurchaseRequest::find($purchaseRequestId);

    if (!$purchaseRequest) {
      return;
    }

    $this->purchaseRequestId = $purchaseRequestId;
    $this->purchaseRequestItemId = $purchaseRequestItemId;
    $this->selectedSupplier = $purchaseRequest->supplier_id;

    if ($this->purchaseRequestItemId) {
      $this->loadExistingPurchaseRequestItem();
    }
  }

  /**
   * Load data for an existing purchase request item
   *
   * @return void
   */
  private function loadExistingPurchaseRequestItem(): void
  {
    $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);

    if (!$purchaseRequestItem) {
      return;
    }

    $this->selectedItem = $purchaseRequestItem->item_id ?? 0;
    $this->selectedSupplier = $purchaseRequestItem->supplier_id ?? 0;
    $this->totalQuantity = $purchaseRequestItem->quantity;
    $this->selectedSupplierItemId = $purchaseRequestItem->supplier_item_id;

    $supplierItem = SupplierItem::where('supplier_id', $this->selectedSupplier)
      ->where('item_id', $purchaseRequestItem->item_id)
      ->first();

    if ($supplierItem && $supplierItem->item) {
      $this->supplierItemPrice = (float) $supplierItem->price;
      $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
      $this->isDiscountRate = (bool) $supplierItem->is_discount_rate;
      $this->getDiscountRate();
      $this->calculateDiscountedPrice();
    }

    foreach ($purchaseRequestItem->sizes as $size) {
      $this->selectedSizes[$size->id] = [
        'id' => $size->id,
        'total' => round($size->pivot->total, 3),
      ];
    }

    $this->quantityByPiece = $purchaseRequestItem->piece_quantity ?? 0;
  }

  /**
   * Get detailed information about the selected item
   *
   * @return Collection
   */
  public function getItemDetails(): Collection
  {
    $item = Item::find($this->selectedItem);
    $itemInsights = [];
    $itemInventories = [];
    $expiryWatchers = [];
    $inventoryAdjustments = [];
    $inventoryWithdrawalItemInsights = [];

    if ($item) {
      $itemInsights = (new CartItemInventoryService())->itemInsights($item->id);
      $itemInventories = Inventory::whereItemId($item->id)
        ->orderByDesc('purchase_date')
        ->take(5)
        ->get();
      $expiryWatchers = Inventory::whereItemId($item->id)
        ->where('expiration_at', '>=', Carbon::today())
        ->orderByDesc('expiration_at')
        ->take(5)
        ->get();
      $inventoryAdjustments = InventoryAdjustment::whereItemId($item->id)
        ->orderByDesc('date')
        ->take(5)
        ->get();
      $inventoryWithdrawalItemInsights = (new InventoryWithdrawalService())
        ->inventoryWithdrawalItemInsights($item->id);
    }

    return collect([
      'itemInsights' => $itemInsights,
      'itemInventories' => $itemInventories,
      'expiryWatchers' => $expiryWatchers,
      'inventoryAdjustments' => $inventoryAdjustments,
      'inventoryWithdrawalItemInsights' => $inventoryWithdrawalItemInsights
    ]);
  }

  /**
   * Get supplier items for the selected item
   *
   * @return \Illuminate\Database\Eloquent\Collection
   */
  public function getSupplierItems()
  {
    $item = Item::find($this->selectedItem);
    $supplierItems = collect([]);

    if ($this->purchaseRequestItemId) {
      $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);
      if ($purchaseRequestItem && $purchaseRequestItem->item) {
        $supplierItems = SupplierItem::whereItemId($purchaseRequestItem->item->id)
          ->orderBy('price')
          ->get();
      }
    } elseif ($item) {
      $purchaseRequest = PurchaseRequest::find($this->purchaseRequestId);

      if ($purchaseRequest && $purchaseRequest->supplier) {
        $supplierItems = SupplierItem::whereItemId($item->id)
          ->where('supplier_id', $purchaseRequest->supplier_id)
          ->orderBy('price')
          ->get();

        $supplierItem = SupplierItem::whereItemId($item->id)
          ->where('supplier_id', $purchaseRequest->supplier->id)
          ->first();

        if ($supplierItem) {
          $this->selectedSupplier = $purchaseRequest->supplier->id;
          $this->supplierItemPrice = (float) $supplierItem->price;
          $this->isDiscountRate = (bool) $supplierItem->is_discount_rate;
          $this->getDiscountRate();
        }
      } else {
        $supplierItems = SupplierItem::whereItemId($item->id)
          ->orderBy('price')
          ->get();
      }
    }

    return $supplierItems;
  }

  public function render()
  {
    $purchaseRequest = PurchaseRequest::find($this->purchaseRequestId);
    $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);
    $purchaseRequestItems = $purchaseRequest->purchaseRequestItems->pluck('item_id');

    if ($purchaseRequest->supplier) {
      $items = Item::select('id', 'name', 'brand_id')->where('item_type', ItemType::GOODS)->whereNotIn('id', $purchaseRequestItems)
        ->whereHas('supplierItems', function ($query) use ($purchaseRequest) {
          $query->where('supplier_id', $purchaseRequest->supplier_id ?? 0);
        })->orderBy('name')->get();
    } else {
      $items = Item::select('id', 'name', 'brand_id')->where('item_type', ItemType::GOODS)->whereNotIn('id', $purchaseRequestItems)
        ->whereHas('supplierItems')->orderBy('name')->get();
    }

    $itemDetails = $this->getItemDetails();
    $itemInsights = $itemDetails['itemInsights'];
    $itemInventories = $itemDetails['itemInventories'];
    $expiryWatchers = $itemDetails['expiryWatchers'];
    $inventoryAdjustments = $itemDetails['inventoryAdjustments'];
    $inventoryWithdrawalItemInsights = $itemDetails['inventoryWithdrawalItemInsights'];
    $supplierItems = $this->getSupplierItems();

    return view('livewire.purchase-request-items.form', compact(
      'purchaseRequest',
      'purchaseRequestItem',
      'items',
      'itemInsights',
      'itemInventories',
      'expiryWatchers',
      'inventoryAdjustments',
      'inventoryWithdrawalItemInsights'
    ));
  }
}
