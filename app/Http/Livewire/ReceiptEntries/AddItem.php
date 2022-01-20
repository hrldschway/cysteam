<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Enums\ItemType;
use App\Enums\PurchaseOrderItemState;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Size;
use App\Models\SupplierItem;
use App\Traits\DiscountTrait;
use Livewire\Component;
use AttributeAccessor;

class AddItem extends Component
{
    use DiscountTrait;

    public $purchaseOrderId;

    public $supplierId;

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

    public $isFree;

    public $selectedSupplierItemId;

    public function rules()
    {
        return [
            'discountRate' => ['required', 'numeric', 'between:0,100'],
            'discount' => ['required', 'numeric'],
            'discountedPrice' => ['required', 'numeric'],
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
            'isFree' => ['required', 'boolean'],
        ];
    }

    protected function calculateDiscountedPrice()
    {
        if($this->isDiscountRate) {
            $discount = (floatval($this->discountRate) / 100) * floatval($this->supplierItemPrice);
            $this->discountedPrice = floatval($this->supplierItemPrice) - $discount;
        } else {
            $this->discountedPrice = $this->supplierItemPrice - $this->discount;
        }
    }

    protected function getDiscountRate()
    {
        // $purchaseOrderItem = PurchaseOrderItem::find($this->purchaseOrderItemId);
        // if($purchaseOrderItem && ($purchaseOrderItem->item_id == $this->selectedItem)
        //     && ($purchaseOrderItem->supplier_id == $this->selectedSupplier)) {
        //     $this->discountRate = $purchaseOrderItem->discount_rate;
        //     $this->discount = $purchaseOrderItem->discount;
        // } else {
            $supplierItem = SupplierItem::where('item_id', $this->selectedItem)
                ->where('supplier_id', $this->selectedSupplier)->first();
            $this->discountRate = $supplierItem->discount_rate;
            $this->discount     = $supplierItem->discount;
        // }
    }

    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;
        foreach($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }
        $totalQuantity += floatval($this->quantityByPiece);
        $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);
    }

    public function updatedSelectedItem($value)
    {
        $supplierItem = SupplierItem::whereItemId($value)->orderBy('price')->first();
        $this->selectedSupplier = $supplierItem->supplier_id;
        $this->supplierItemPrice = $supplierItem->price;
        $this->isDiscountRate = $supplierItem->is_discount_rate;
        $this->getDiscountRate();
        $this->supplierItems = SupplierItem::whereItemId($value)->orderBy('price')->get();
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

    public function addSelectedSize($size)
    {
        $doesExists = array_key_exists($size, $this->selectedSizes);

        if($doesExists) {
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
        if($size == 'piece') {
            if($this->quantityByPiece > 0 && $this->totalQuantity > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 0) {
                $this->selectedSizes[$size]['total']--;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function increaseSelectedSize($size)
    {
        if($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if($size == 'piece') {
            if($totalValue >  0 && $this->totalQuantity > 0) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;

            if($totalValue <= 0) {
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

    public function store()
    {
        $this->validate();

        $purchaseOrder = PurchaseOrder::find($this->purchaseOrderId);

        $purchaseOrderItem = new PurchaseOrderItem();

        $purchaseOrderItem->purchase_order_id   = $purchaseOrder->id;
        $purchaseOrderItem->item_id             = $this->selectedItem;
        $purchaseOrderItem->original_quantity   = $this->totalQuantity;
        $purchaseOrderItem->quantity            = $this->totalQuantity;
        $purchaseOrderItem->price               = $this->isFree ? 0 : $this->supplierItemPrice;
        $purchaseOrderItem->supplier_item_id    = $this->selectedSupplierItemId;
        $purchaseOrderItem->discount_rate       = $this->discountRate;
        $purchaseOrderItem->discount            = $this->discount;
        $purchaseOrderItem->discounted_price    = $this->discountedPrice;
        $purchaseOrderItem->state               = PurchaseOrderItemState::IN_PROGRESS;
        $purchaseOrderItem->is_additional       = true;
        $purchaseOrderItem->is_free             = $this->isFree;
        $purchaseOrderItem->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);

            $attachedSize = $purchaseOrderItem->sizes()->where('sizes.id', $currentSize->id)->first();

            if($attachedSize) {
                $attachedSize->pivot->total = $selectedSize['total'];
                $attachedSize->pivot->save();
            } else {
                $purchaseOrderItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
            }
        }

        $detachedSizes = $purchaseOrderItem->sizes()
            ->whereNotIn('sizes.id', array_keys($this->selectedSizes))->get();

        foreach($detachedSizes as $detachSize) {
            $purchaseOrderItem->sizes()->detach($detachSize);
        }

        $this->calculatePurchaseDiscounts($purchaseOrder);

        return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id);
    }

    public function mount($purchaseOrderId, $supplierId)
    {
        $this->purchaseOrderId = $purchaseOrderId;

        $this->supplierId = $supplierId;
    }

    public function render()
    {
        $purchaseOrder = PurchaseOrder::find($this->purchaseOrderId);

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems->pluck('item_id');

        $items = Item::select('id', 'name', 'brand_id')->where('item_type', ItemType::GOODS)->whereNotIn('id', $purchaseOrderItems)
            ->whereHas('supplierItems', function ($query) {
              $query->where('supplier_id', $this->supplierId);
            })->orderBy('name')->get();

        return view('livewire.receipt-entries.add-item', compact('purchaseOrder', 'items'));
    }
}
