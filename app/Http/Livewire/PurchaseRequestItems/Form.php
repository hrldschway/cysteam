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
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $purchaseRequestId;

    public $purchaseRequestItemId;

    public $selectedItem;

    public $selectedSupplier;

    public $discountRate = 0;

    public $discount = 0;

    public $discountedPrice = 0;

    public $isDiscountRate = false;

    public $quantityByPiece = 0;

    public $totalQuantity = 0;

    public $supplierItemPrice = 0;

    public $supplierItems = [];

    public $sizes = [];

    public $selectedSizes = [];

    public $selectedSupplierItemId;

    public $itemSizes = [];

    public function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'discountRate' => ['required', 'numeric', 'between:0,100'],
            'discount' => ['required', 'numeric'],
            'discountedPrice' => ['required', 'numeric'],
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected $validationAttributes = [
        'selectedItem' => 'item',
    ];

    protected function calculateDiscountedPrice()
    {
        if ($this->isDiscountRate) {
            $discount = (floatval($this->discountRate) / 100) * floatval($this->supplierItemPrice);
            $this->discountedPrice = floatval($this->supplierItemPrice) - $discount;
        } else {
            $this->discountedPrice = $this->supplierItemPrice - $this->discount;
        }
    }

    protected function getDiscountRate()
    {
        $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);
        if (
            $purchaseRequestItem && ($purchaseRequestItem->item_id == $this->selectedItem)
            && ($purchaseRequestItem->supplier_id == $this->selectedSupplier)
        ) {
            $this->discountRate = $purchaseRequestItem->discount_rate;
            $this->discount = $purchaseRequestItem->discount;
        } else {
            $supplierItem = SupplierItem::where('item_id', $this->selectedItem)
                ->where('supplier_id', $this->selectedSupplier)->first();
            $this->discountRate = $supplierItem->discount_rate;
            $this->discount     = $supplierItem->discount;
        }
    }

    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;
        foreach ($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }
        $totalQuantity += floatval($this->quantityByPiece);
        $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $supplierItem = SupplierItem::whereItemId($value)->orderBy('price')->first();
        $this->itemSizes = $supplierItem->item->sizes;
        $this->selectedSupplier = $supplierItem->supplier_id;
        $this->supplierItemPrice = $supplierItem->price;
        $this->isDiscountRate = $supplierItem->is_discount_rate;
        $this->getDiscountRate();
        $this->calculateDiscountedPrice();
        $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
        $this->selectedSupplierItemId = $supplierItem->id;
    }

    public function updatedSelectedSupplier($value)
    {
        $supplierItem = SupplierItem::whereItemId($this->selectedItem)->whereSupplierId($this->selectedSupplier)->first();
        $this->isDiscountRate = $supplierItem->is_discount_rate;
        $this->supplierItemPrice = $supplierItem->price;
        $this->getDiscountRate();
        $this->calculateDiscountedPrice();
        $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
        $this->selectedSupplierItemId = $supplierItem->id;
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }
    
    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function addSelectedSize($size)
    {
        $doesExists = array_key_exists($size, $this->selectedSizes);

        if ($doesExists) {
            $this->selectedSizes[$size]['total'] += 1;
        } else {
            $this->selectedSizes[$size] = [
                'id' => $size,
                'total' => 1,
            ];
        }

        $this->calculateTotalQuantity();
    }

    public function decreaseSelectedSize($size)
    {
        if ($size == 'piece') {
            if ($this->quantityByPiece > 0 && $this->totalQuantity > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if ($this->selectedSizes[$size]['total'] > 0) {
                $this->selectedSizes[$size]['total']--;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function increaseSelectedSize($size)
    {
        if ($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if ($size == 'piece') {
            if ($totalValue >  0 && $this->totalQuantity > 0) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;

            if ($totalValue <= 0) {
                $this->selectedSizes[$size]['total'] = 0;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity();
    }

    public function save()
    {
        $this->validate();

        if ($this->totalQuantity > 0) {
            $purchaseRequestItem = PurchaseRequestItem::whereId($this->purchaseRequestItemId)->first();

            if (!$purchaseRequestItem) {
                $purchaseRequestItem = new PurchaseRequestItem();
            }

            $purchaseRequestItem->item_id             = $this->selectedItem;
            $purchaseRequestItem->supplier_id         = $this->selectedSupplier;
            $purchaseRequestItem->supplier_item_id    = $this->selectedSupplierItemId;
            $purchaseRequestItem->purchase_request_id = $this->purchaseRequestId;
            $purchaseRequestItem->price               = $this->supplierItemPrice;
            $purchaseRequestItem->discount_rate       = $this->discountRate;
            $purchaseRequestItem->discount            = $this->discount;
            $purchaseRequestItem->discounted_price    = $this->discountedPrice;
            $purchaseRequestItem->quantity            = $this->totalQuantity;
            $purchaseRequestItem->save();

            foreach ($this->selectedSizes as $selectedSize) {
                $currentSize = Size::find($selectedSize['id']);

                $attachedSize = $purchaseRequestItem->sizes()->where('sizes.id', $currentSize->id)->first();

                if ($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $purchaseRequestItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            }

            $detachedSizes = $purchaseRequestItem->sizes()
                ->whereNotIn('sizes.id', array_keys($this->selectedSizes))->get();

            foreach ($detachedSizes as $detachSize) {
                $purchaseRequestItem->sizes()->detach($detachSize);
            }

            $this->closeModal();
            $this->emitTo('purchase-requests.details', 'refresh');
            $this->emitTo('purchase-request-items.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase request item was successfully created.',
            ]);
        } else {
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
        }
    }

    public function mount($purchaseRequestId, $purchaseRequestItemId = null)
    {
        $this->purchaseRequestId = $purchaseRequestId;

        $this->purchaseRequestItemId = $purchaseRequestItemId;

        if ($this->purchaseRequestItemId) {
            $purchaseRequestItem = PurchaseRequestItem::findOrFail($this->purchaseRequestItemId);
            $this->selectedItem = object_get($purchaseRequestItem, 'item_id', 0);
            $this->selectedSupplier = object_get($purchaseRequestItem, 'supplier_id', 0);
            $this->totalQuantity = $purchaseRequestItem->quantity;
            $this->selectedSupplierItemId = $purchaseRequestItem->supplier_item_id;

            $supplierItem = SupplierItem::where('supplier_id', $this->selectedSupplier)->where('item_id', $purchaseRequestItem->item_id)->first();

            $this->supplierItemPrice = object_get($supplierItem, 'price', 0);
            $this->sizes = $supplierItem->item->sizes()->orderBy('name')->get();
            $this->isDiscountRate = $supplierItem->is_discount_rate;
            $this->getDiscountRate();
            $this->calculateDiscountedPrice();

            foreach ($purchaseRequestItem->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id'    => $size->id,
                    'total' => round($size->pivot->total, 3),
                ];
            }

            $this->quantityByPiece = $purchaseRequestItem->piece_quantity;
        }
    }

    public function getItemDetails()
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
                ->orderByDesc('purchase_date')->take(5)->get();
            $expiryWatchers = Inventory::whereItemId($item->id)
                ->where('expiration_at', '>=', Carbon::today())
                ->orderByDesc('expiration_at')->take(5)->get();
            $inventoryAdjustments = InventoryAdjustment::whereItemId($item->id)
                ->orderByDesc('date')->take(5)->get();
            $inventoryWithdrawalItemInsights = (new InventoryWithdrawalService())->inventoryWithdrawalItemInsights($item->id);
        }

        return collect([
            'itemInsights' => $itemInsights,
            'itemInventories' => $itemInventories,
            'expiryWatchers' => $expiryWatchers,
            'inventoryAdjustments' => $inventoryAdjustments,
            'inventoryWithdrawalItemInsights' => $inventoryWithdrawalItemInsights
        ]);
    }

    public function getSupplierItems()
    {
        $item = Item::find($this->selectedItem);
        $supplierItems = [];
        if ($this->purchaseRequestItemId) {
            $purchaseRequestItem = PurchaseRequestItem::find($this->purchaseRequestItemId);
            $supplierItems = SupplierItem::whereItemId(
                object_get($purchaseRequestItem->item, 'id', null)
            )->orderBy('price')->get();
        } elseif ($item) {
            $purchaseRequest = PurchaseRequest::find($this->purchaseRequestId);
            if ($purchaseRequest->supplier) {
                $supplierItems = SupplierItem::whereItemId($item->id)
                    ->where('supplier_id', object_get($purchaseRequest, 'supplier_id', 0))
                    ->orderBy('price')->get();

                $supplierItem = SupplierItem::whereItemId($item->id)
                    ->where('supplier_id', $purchaseRequest->supplier->id)->first();
                $this->selectedSupplier = $purchaseRequest->supplier->id;
                $this->supplierItemPrice = $supplierItem->price;
                $this->isDiscountRate = $supplierItem->is_discount_rate;
                $this->getDiscountRate();
            } else {
                $supplierItems = SupplierItem::whereItemId($item->id)->orderBy('price')->get();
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
                    $query->where('supplier_id', object_get($purchaseRequest, 'supplier_id', 0));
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
