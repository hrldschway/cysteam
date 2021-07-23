<?php

namespace App\Traits;

use App\Enums\PurchaseRequestDateRange;
use App\Enums\PurchaseRequestState;
use App\Models\Item;
use App\Models\PurchaseRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait PurchaseRequestable {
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
            default:
                $startDate = Carbon::now();
                break;
        }

        return $startDate;
    }

    private function getSoldItems($dateRange)
    {
        $startDate = $this->getStartDate($dateRange);

        $items = Item::whereHas('cartItems', function($query) use($startDate) {
                $query->whereDate('created_at', '>=' , $startDate)
                    ->whereDate('created_at', '<=' , Carbon::now());
            })->withSum(['cartItems:quantity' => function($query) use($startDate) {
                $query->whereDate('created_at', '>=' , $startDate)
                    ->whereDate('created_at', '<=' , Carbon::now());
            }])->get();

        return $items;
    }

    public function createPurchaseRequestItems(PurchaseRequest $purchaseRequest, $dateRange)
    {
        $items = $this->getSoldItems($dateRange);
        
        foreach($items as $item) {
            $lowestPriceSupplierItem = $item->supplierItems()->orderBy('price')->first();

            $discountedPrice = object_get($lowestPriceSupplierItem, 'price', 0)
                - object_get($lowestPriceSupplierItem, 'discount', 0);
            if($lowestPriceSupplierItem && $lowestPriceSupplierItem->is_discount_rate) {
                $discountedPrice = object_get($lowestPriceSupplierItem, 'price', 0)
                * ((100 - object_get($lowestPriceSupplierItem, 'discount_rate', 0)) / 100);
            }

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
            $purchaseRequestItem->discounted_price = $discountedPrice;
            $purchaseRequestItem->save();
        }
    }

    public function createPurchaseRequest($dateRange = null)
    {
        $dateRange = Str::title(Str::replace('-', ' ', $dateRange));

        if(!in_array($dateRange, PurchaseRequestDateRange::getValues())) {
            request()->session()->flash('error', 'Provide a valid date range.');
            return redirect()->back();
        }

        try {
            DB::beginTransaction();

            $purchaseRequest = PurchaseRequest::where('date_range', $dateRange)
                ->where('state', PurchaseRequestState::GENERATING)
                ->whereDate('created_at', Carbon::now())->firstOrNew();
            $purchaseRequest->name = 'From ' . $dateRange . ' ' . date('F j, Y');
            $purchaseRequest->description = 'Purchase Request from ' . $dateRange . ' ' . date('F j, Y');
            $purchaseRequest->state = PurchaseRequestState::GENERATING;
            $purchaseRequest->date_range = $dateRange;
            $purchaseRequest->user_id = auth()->user()->id;
            $purchaseRequest->save();
    
            $this->createPurchaseRequestItems($purchaseRequest, $dateRange);
            DB::commit();
            request()->session()->flash('status', 'The purchase request was generated.');
            return redirect()->back();
        } catch(\Throwable $th) {
            DB::rollBack();
            request()->session()->flash('status', 'Something went wrong when generating purchase request.');
            return redirect()->back();
        }
    }
}