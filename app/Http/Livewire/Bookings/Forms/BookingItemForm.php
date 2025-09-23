<?php

namespace App\Http\Livewire\Bookings\Forms;

use App\Helpers\AttributeAccessorHelper;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\PricingItem;
use App\Models\Size;
use App\Models\TruckingItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BookingItemForm extends ModalComponent
{
    use LivewireAlert;

    public $bookingId;
    public $truckingId;
    public $bookingItemId;
    public $selectedSupplier = null;
    public $selectedCategory = null;
    public $selectedItem = null;
    public $hasItemVariants = false;
    public $selectedVariant = null;
    public $price = 0;
    public $priceMarkupPercentage = 0;
    public $isMarkupPercentage = 0;
    public $priceMarkupAmount = 0;
    public $priceWithTax = 0;
    public $taxedPriceWithMarkup = 0;
    public $finalPrice = 0;
    public $discount = 0;
    public $isPercentage;
    public $quantityByPiece = 0;
    public $totalQuantity = 0;
    public $sizes = [];
    public $selectedSizes = [];
    public $truckingItemQuantity = 0;
    public $allowedTotalQuantity = 0;
    public $errorMessage = null;
    public $isButtonEnabled = true;
    public $hasPricingItem;
    public $pricingItem;
    public $discountRate = 0;
    public $isCustomPrice = false;
    public $customPrice = 0;

    protected function getTruckingItem()
    {
        return TruckingItem::where('trucking_id', $this->truckingId)
            ->where('item_id', $this->selectedItem)->first();
    }

    protected function getAllowedTotalQuantity()
    {
        $item = Item::where('id', $this->selectedItem)->first();

        return object_get($item, 'total_inventory', 0);
    }

    protected function rules()
    {
        $customPriceValidation = $this->isCustomPrice ? 'gt:0' : 'gte:0';

        return [
            'price' => ['required'],
            'priceMarkupPercentage' => ['nullable', 'numeric', 'gte:0'],
            'customPrice' => ['bail', 'nullable', 'numeric', $customPriceValidation],
            'isCustomPrice' => ['boolean']
        ];
    }

    public function updatedIsCustomPrice($value)
    {
        if ($value == true) {
            $this->finalPrice = $this->customPrice;
            $this->priceMarkupAmount = 0;
            $this->discount = 0;
        } else {
            $this->customPrice = 0;
            if ($this->selectedItem) {
                $booking = Booking::find($this->bookingId);
                $item = Item::find($this->selectedItem);
                $this->price = $item->price;
                
                // Use VAT-aware pricing based on booking's VAT type
                $this->priceWithTax = $item->getVatAwarePriceWithTax($booking->vat_type ?? 'vat_sale');
            }
            $this->calculatedFinalPrice();
        }
    }

    public function updatedCustomPrice($value)
    {
        if ($value != '') {
            $this->customPrice = $value;
            $this->finalPrice = $value;
        } else {
            $this->customPrice = 0;
            $this->finalPrice = 0;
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
        $this->totalQuantity = AttributeAccessorHelper::format_quantity($totalQuantity);
    }

    protected function getDiscount($bookingItemId = null)
    {
        $booking = Booking::find($this->bookingId);

        $bookingItem = BookingItem::find($bookingItemId);

        $selectedItem = $bookingItem ? $bookingItem->item_id : $this->selectedItem;

        if ($booking->customer->pricing) {
            $pricing = $booking->customer->pricing;
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $selectedItem)->first();

            $this->discount = object_get($pricing, 'discount_rate', 0);

            if ($pricingItem) {
                $this->isPercentage = false;
                $pricingItem->is_percentage && $this->isPercentage = true;
                $this->discount = object_get($pricingItem, 'discount', 0);
            }

            $this->calculatedFinalPrice();
        }
    }

    protected function calculatedFinalPrice()
    {
        if ($this->discount == '') {
            $this->discount = 0;
        }

        $price = floatval($this->priceWithTax) + floatval($this->priceMarkupAmount);

        $this->finalPrice = floatval($price) - floatval($this->discount);

        if ($this->isPercentage) {
            $this->finalPrice = (floatval($price)
                * (100 - floatval($this->discount)) / 100);
        }
    }

    protected function checkIfHasEndingInventory()
    {
        $booking = Booking::find($this->bookingId);

        $trucking = $booking->trucking;

        if ($trucking) {
            $truckingItem = $trucking->truckingItems()->where('item_id', $this->selectedItem)->first();

            $this->reset('errorMessage');

            if ($truckingItem && !$truckingItem->is_ended) {
                $this->errorMessage = 'The trucking item does not have an ending inventory yet.';
            }
        }
    }

    protected function updatedIsMarkupPercentage($value)
    {
        if ($value == 1) {
            $this->getTaxedPriceWithMarkup();
        } else {
            $this->getTaxedPriceWithNormalMarkup();
        }
        $this->calculatedFinalPrice();
    }

    protected function getTaxedPriceWithNormalMarkup()
    {
        $this->priceMarkupAmount = floatval($this->priceMarkupPercentage);
        $this->taxedPriceWithMarkup = $this->priceWithTax + $this->priceMarkupAmount;
    }

    protected function getTaxedPriceWithMarkup()
    {
        $this->priceMarkupAmount = ($this->priceWithTax * floatval($this->priceMarkupPercentage)) / 100;
        $this->taxedPriceWithMarkup = $this->priceWithTax + $this->priceMarkupAmount;
    }

    protected function updatedPriceMarkupPercentage()
    {
        if ($this->priceMarkupPercentage == '') {
            $this->priceMarkupPercentage = 0;
        }

        if ($this->isMarkupPercentage) {
            $this->getTaxedPriceWithMarkup();
        } else {
            $this->getTaxedPriceWithNormalMarkup();
        }
        $this->getDiscount();
        $this->calculatedFinalPrice();
    }

    public function updatedDiscount($value)
    {
        $this->calculatedFinalPrice();
    }

    public function updatedIsPercentage()
    {
        $this->calculatedFinalPrice();
    }

    public function getIsDiscountPercentage()
    {
        return $this->hasPricingItem ? $this->pricingItem->is_percentage : $this->isPercentage;
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function getDiscountValue()
    {
        $discount = 0;

        if ($this->hasPricingItem) {
            $discount = AttributeAccessorHelper::format_quantity($this->pricingItem->discount);

            if ($this->pricingItem->is_percentage) {
                $discount = AttributeAccessorHelper::format_quantity($this->pricingItem->discount);
            }
        } else {
            $discount = AttributeAccessorHelper::format_quantity($this->discount);
        }

        return $discount;
    }

    public function getDiscountRate()
    {
        $booking = Booking::find($this->bookingId);
        $discountRate = 0;
        $priceWithTaxAndMarkup = floatval($this->priceWithTax) + floatval($this->priceMarkupAmount);

        $pricing = object_get($booking->customer, 'pricing', false);

        if ($pricing) {
            $discountRate = $pricing->discount_rate ?? 0;

            if ($this->hasPricingItem) {
                if ($this->pricingItem->is_percentage) {
                    $discountRate = $this->pricingItem->discount;
                } else {
                    $discountRate = ($this->pricingItem->discount / $priceWithTaxAndMarkup) * 100;
                }
            } else {
                if ($this->isPercentage) {
                    $discountRate = $this->discount;
                } else {
                    $discountRate = ($this->discount / $priceWithTaxAndMarkup) * 100;
                }
            }
        } else {
            if ($this->isPercentage) {
                $discountRate = $this->discount;
            } else {
                $discountRate = ($this->discount / $priceWithTaxAndMarkup) * 100;
            }
        }

        return $discountRate;
    }

    public function updated($value)
    {
        $this->validateOnly($value);
        $this->checkIfHasEndingInventory();
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);
        $booking = Booking::find($this->bookingId);
        $trucking = $booking->trucking;

        $this->hasItemVariants = $item->itemVariants()->exists();

        $this->hasPricingItem = PricingItem::where('item_id', $this->selectedItem)
            ->where(
                'pricing_id',
                Customer::select('pricing_id')
                    ->where('id', $booking->customer_id)
                    ->pluck('pricing_id')->first()
            )
            ->exists();

        if ($this->hasPricingItem) {
            $this->pricingItem = $booking->customer->pricing->pricingItems()
                ->where('item_id', $this->selectedItem)->first();
        }

        if ($item) {
            $this->price = $item->price;
            
            // Use VAT-aware pricing based on booking's VAT type
            $this->priceWithTax = $item->getVatAwarePriceWithTax($booking->vat_type ?? 'vat_sale');
            
            if ($this->isCustomPrice) {
                $this->finalPrice = $this->customPrice;
            } else {
                $this->calculatedFinalPrice();
            }
            $this->getDiscount();
            $this->reset('selectedSizes');

            if ($trucking) {
                $truckingItem = $trucking->truckingItems()->where('item_id', $item->id)->first();
                foreach ($truckingItem->sizes as $size) {
                    $this->selectedSizes[$size->id] = [
                        'id' => $size->id,
                        'total' => 0,
                    ];
                }
                $this->truckingItemQuantity = object_get($truckingItem, 'quantity');
                $this->checkIfHasEndingInventory();
            } else {
                foreach ($item->sizes as $size) {
                    $this->selectedSizes[$size->id] = [
                        'id' => $size->id,
                        'total' => 0,
                    ];
                }
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();
        } else {
            $this->reset([
                'price', 'priceWithTax', 'discountRate', 'finalPrice',
                'sizes', 'totalQuantity', 'allowedTotalQuantity'
            ]);
        }
        $this->reset(['selectedVariant']);
        if ($this->hasItemVariants) {
            $this->dispatchBrowserEvent('render-item-variant-select');
        }

        if ($this->isMarkupPercentage) {
            $this->getTaxedPriceWithMarkup();
        } else {
            $this->getTaxedPriceWithNormalMarkup();
        }
    }

    public function updatedSelectedVariant($value)
    {
        $item = Item::find($this->selectedItem);
        $booking = Booking::find($this->bookingId);
        $trucking = $booking->trucking;
        $itemVariant = ItemVariant::find($value);

        if ($itemVariant) {
            // Handle VAT-aware pricing for variants based on booking's VAT type
            $bookingVatType = $booking->vat_type ?? 'vat_sale';
            
            if ($bookingVatType === 'vat_sale') {
                // For VAT sale, use the variant price as is (with tax)
                $this->priceWithTax = $itemVariant->price;
                $this->price = round($itemVariant->price - getVatAmount($this->priceWithTax), 2);
            } else {
                // For zero rated and VAT exempt, remove tax from variant price
                $this->price = round($itemVariant->price - getVatAmount($itemVariant->price), 2);
                $this->priceWithTax = $this->price; // Same as price for non-VAT types
            }
            
            $this->getDiscount();
            $this->reset('selectedSizes');

            if ($trucking) {
                $truckingItem = $trucking->truckingItems()->where('item_id', $item->id)->first();
                foreach ($truckingItem->sizes as $size) {
                    $this->selectedSizes[$size->id] = [
                        'id' => $size->id,
                        'total' => 0,
                    ];
                }
                $this->truckingItemQuantity = $truckingItem->quantity;
                $this->checkIfHasEndingInventory();
            } else {
                foreach ($item->sizes as $size) {
                    $this->selectedSizes[$size->id] = [
                        'id' => $size->id,
                        'total' => 0,
                    ];
                }
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();
        } else {
            $this->reset([
                'price', 'priceWithTax', 'discountRate', 'finalPrice',
                'sizes', 'totalQuantity', 'allowedTotalQuantity'
            ]);
        }
    }

    public function updatedQuantityByPiece()
    {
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
        $this->checkIfHasEndingInventory();
    }

    public function increaseSelectedSize($size)
    {
        if ($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
        $this->checkIfHasEndingInventory();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if ($size == 'piece') {
            if ($totalValue > 0 && $this->totalQuantity > 0) {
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

        $this->checkIfHasEndingInventory();
        $this->calculateTotalQuantity();
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity();
    }

    public function saveBookingItem()
    {
        if ($this->errorMessage) {
            return;
        }

        $priceWithTax = $this->customPrice;
        $priceWithoutTax = $priceWithTax / (1 + env('TAX'));

        $bookingItem = BookingItem::find($this->bookingItemId);
        !$bookingItem && $bookingItem = new BookingItem();
        $bookingItem->booking_id = $this->bookingId;
        $this->selectedItem && $bookingItem->item_id = $this->selectedItem;
        $bookingItem->price = $this->customPrice > 0 ? round($priceWithoutTax, 2) : $this->price;
        $bookingItem->custom_price = $this->isCustomPrice ? $this->customPrice : 0;
        $bookingItem->final_price = $this->finalPrice;
        $bookingItem->quantity = $this->totalQuantity;
        $bookingItem->served_quantity = $this->totalQuantity;
        $bookingItem->discount = $this->getDiscountValue();
        $bookingItem->is_discount_percentage = $this->getIsDiscountPercentage();
        $bookingItem->discount_rate = $this->getDiscountRate();
        $bookingItem->price_markup_percentage = $this->priceMarkupPercentage ? $this->priceMarkupPercentage : null;
        $bookingItem->is_markup_percentage = $this->isMarkupPercentage;
        $bookingItem->price_markup_amount = $this->priceMarkupAmount ? $this->priceMarkupAmount : null;
        $bookingItem->save();

        foreach ($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $bookingItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if ($selectedSize['total'] > 0) {
                if ($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $bookingItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            } elseif ($selectedSize['total'] === 0) {
                $bookingItem->sizes()->detach($currentSize);
            }
        }

        $currentAttachedTruckingItem = $bookingItem->truckingItems()
            ->where('trucking_items.id', 1)->first();

        if ($currentAttachedTruckingItem) {
            $currentAttachedTruckingItem->pivot->quantity = $bookingItem->quantity;
            $currentAttachedTruckingItem->pivot->save();
        } else {
            $bookingItem->truckingItems()->attach(
                $this->getTruckingItem(),
                ['quantity' => $bookingItem->quantity]
            );
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isButtonEnabled) {
            $this->saveBookingItem();
            $this->isButtonEnabled = false;
        }

        $statusMessage = $this->bookingItemId ?
        'The booking item was successfully updated.' :
        'The booking item was successfully created.';

        $this->closeModal();
        $this->emitTo('bookings.booking-item-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($bookingId, $bookingItemId = null)
    {
        $this->bookingId = $bookingId;
        $this->bookingItemId = $bookingItemId;
        $this->isPercentage = true;

        $booking = Booking::find($this->bookingId);

        $this->truckingId = $booking->trucking_id;

        if ($this->bookingItemId) {
            $bookingItem = BookingItem::find($this->bookingItemId);
            $this->isCustomPrice = $bookingItem->custom_price == 0 ? false : true;
            $this->selectedItem = $bookingItem->item_id;
            $this->price = $bookingItem->price;
            $this->customPrice = $bookingItem->custom_price;
            $this->discount = $bookingItem->discount;
            $this->isPercentage = $bookingItem->is_discount_percentage;
            
            // Recalculate price with tax based on current booking's VAT type
            if (!$this->isCustomPrice) {
                $item = Item::find($bookingItem->item_id);
                $this->priceWithTax = $item->getVatAwarePriceWithTax($booking->vat_type ?? 'vat_sale');
            } else {
                $this->priceWithTax = $bookingItem->price_with_tax;
            }
            
            $this->priceMarkupAmount = $bookingItem->price_markup_amount;
            $this->priceMarkupPercentage = $bookingItem->price_markup_percentage;
            $this->isMarkupPercentage = $bookingItem->is_markup_percentage;
            $this->taxedPriceWithMarkup = $this->priceWithTax + $this->priceMarkupAmount;
            $this->quantityByPiece = $bookingItem->quantity_by_piece;
            $this->totalQuantity = $bookingItem->quantity;
            $this->calculatedFinalPrice();

            if ($trucking = $booking->trucking) {
                $truckingItem = $trucking->truckingItems()->where('item_id', $bookingItem->item_id)->first();
                $this->truckingItemQuantity = object_get($truckingItem, 'quantity');
            }

            $this->checkIfHasEndingInventory();

            foreach ($bookingItem->item->sizes as $size) {
                $currentSize = $bookingItem->sizes()->where('sizes.id', $size->id)->first();
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => round($currentSize ? object_get($currentSize->pivot, 'total', 0) : 0, 3),
                ];
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();

            if ($this->bookingItemId) {
                $this->hasPricingItem = PricingItem::where('item_id', $bookingItem->item_id)
                    ->where(
                        'pricing_id',
                        Customer::select('pricing_id')
                            ->where('id', $booking->customer_id)
                            ->pluck('pricing_id')->first()
                    )
                    ->exists();

                if ($this->hasPricingItem) {
                    $this->pricingItem = $booking->customer->pricing->pricingItems()
                        ->where('item_id', $bookingItem->item_id)->first();
                }
            }
        }
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);
        $bookingItem = BookingItem::find($this->bookingItemId);
        !$bookingItem && $bookingItem = new BookingItem();

        return view('livewire.bookings.forms.booking-item-form', compact('booking', 'bookingItem'));
    }
}
