<?php

namespace App\Traits;

use App\Enums\PurchaseRequestDateRange;
use App\Enums\PurchaseRequestState;
use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait PurchaseRequestable {
    public function getLowestSupplierItemPrice(Item $item)
    {
        return $item->supplierItems->sortBy('discounted_price')->first();
    }

    public function attachPurchaseRequestItemSizes(PurchaseRequestItem $purchaseRequestItem, Item $item, $dateRange)
    {
        $startDate = $this->getStartDate($dateRange);

        $purchaseRequestItem->sizes()->detach();

        $cartItems = $item->cartItems()->whereHas('sizes')->with('sizes')
            ->whereDate('created_at', '>=' , $startDate)
            ->whereDate('created_at', '<=' , Carbon::now())->get();

        foreach($cartItems as $cartItem) {
            foreach($cartItem->sizes as $size) {
                $selectedSize = $purchaseRequestItem->sizes()->where('sizes.id', $size->id)->first();
               
                if($selectedSize) {
                    $pivotTotal = $selectedSize->pivot->total + $size->pivot->total;
                    $purchaseRequestItem->sizes()->updateExistingPivot($size->id, ['total' => $pivotTotal]);
                } else {
                    $purchaseRequestItem->sizes()->attach($size->id, ['total' => $size->pivot->total]);
                }
            }
        }
    }

    public function getStartDate($dateRange)
    {
        switch ($dateRange) {
            case PurchaseRequestDateRange::LAST_WEEK:
                $startDate = Carbon::now()->subWeek();
                break;
            case PurchaseRequestDateRange::LAST_TWO_WEEKS:
                $startDate = Carbon::now()->subWeeks(2);
                break;
            case PurchaseRequestDateRange::LAST_FOUR_WEEKS:
                $startDate = Carbon::now()->subWeeks(4);
                break;
        }

        return $startDate;
    }

    private function getSoldItems(PurchaseRequest $purchaseRequest, $dateRange)
    {
        $startDate = $this->getStartDate($dateRange);

        $items = Item::whereHas('cartItems', function($query) use($purchaseRequest, $startDate) {
                $query->whereDate('created_at', '>=' , $startDate)
                    ->whereDate('created_at', '<=' , $purchaseRequest->created_at);
            })->withSum(['cartItems:quantity' => function($query) use($purchaseRequest, $startDate) {
                $query->whereDate('created_at', '>=' , $startDate)
                    ->whereDate('created_at', '<=' , $purchaseRequest->created_at);
            }])->get();

        return $items;
    }

    public function createItemPurchaseRequestItem(Item $item, PurchaseRequest $purchaseRequest, $dateRange)
    {
        $lowestPriceSupplierItem = $this->getLowestSupplierItemPrice($item);

        $purchaseRequestItem = $purchaseRequest->purchaseRequestItems()
            ->where('item_id', $item->id)->firstOrNew();
        $purchaseRequestItem->purchase_request_id = $purchaseRequest->id;
        $purchaseRequestItem->item_id = $item->id;
        $purchaseRequestItem->supplier_id = object_get($lowestPriceSupplierItem, 'supplier_id', null);
        $purchaseRequestItem->supplier_item_id = object_get($lowestPriceSupplierItem, 'id', null);
        $purchaseRequestItem->quantity = $item->cart_items_quantity_sum;
        $purchaseRequestItem->price = object_get($lowestPriceSupplierItem, 'price', 0);
        $purchaseRequestItem->discount_rate = object_get($lowestPriceSupplierItem, 'discount_rate', 0);
        $purchaseRequestItem->discount = object_get($lowestPriceSupplierItem, 'discount', 0);
        $purchaseRequestItem->discounted_price = object_get($lowestPriceSupplierItem, 'discounted_price', 0);
        $purchaseRequestItem->save();

        $this->attachPurchaseRequestItemSizes($purchaseRequestItem, $item, $dateRange);
    }

    public function createPurchaseRequestItems(PurchaseRequest $purchaseRequest, $dateRange)
    {
        $items = $this->getSoldItems($purchaseRequest, $dateRange);

        if(app()->runningInConsole()) {
            $this->info('Creating purchase request items for ' . count($items) . ' items.');
            $this->withProgressBar($items, function($item) use($dateRange, $purchaseRequest) {
                $this->createItemPurchaseRequestItem($item, $purchaseRequest, $dateRange);
            });
            $this->newLine();
        } else {
            foreach($items as $item) {
                $this->createItemPurchaseRequestItem($item, $purchaseRequest, $dateRange);
            }
        }
    }

    public function createPurchaseRequest($dateRange = null)
    {
        if(!in_array($dateRange, PurchaseRequestDateRange::getValues())) {
            return response()->json(['type' => 'error', 'message' => 'Provide a valid date range.']);
        }

        $purchaseRequest = PurchaseRequest::where('date_range', $dateRange)
            ->where('state', PurchaseRequestState::GENERATING)
            ->whereDate('created_at', Carbon::now())->first();
    
        if(!$purchaseRequest) {
            return response()->json(['type' => 'status', 'message' => 'No purchase request found. Skipping...']);
        }

        try {
            DB::beginTransaction();

            $this->createPurchaseRequestItems($purchaseRequest, $dateRange);

            $purchaseRequest->state = PurchaseRequestState::GENERATED;
            $purchaseRequest->save();

            DB::commit();
            return response()->json(['type' => 'status', 'message' => 'The purchase request was generated.', 'purchaseRequest' => $purchaseRequest->id]);
        } catch(\Throwable $th) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => 'Something went wrong when generating purchase request.']);
        }
    }
}