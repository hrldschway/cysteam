<?php declare(strict_types = 1);

namespace App\Services;

use App\Http\Resources\CartItemInventoryResource;
use App\Models\CartItemInventory;
use App\Models\Item;

class CartItemInventoryService
{
    public function itemInsights(Item $item)
    {
        
        // $itemInsights = collect();
        // $cartItemIds = $item->cartItems()->pluck('id');
        // dd($cartItemIds);
        // dd(today()->subDays(7));
        // $cartItemInventories = CartItemInventory::whereIn('cart_item_id', $cartItemIds);
        // dd($cartItemInventories->get());

        // dd($cartItemInventories->whereDate('created_at', '>=', today()->subWeeks(3))->get());
        // dd($cartItemInventories->whereDate('created_at', '>=', today()->subWeek())->get());

        $last7Days = CartItemInventory::where('item_id', $item->id)
            // whereIn('cart_item_id', $cartItemIds)
            ->whereDate('created_at', '>=', today()->subWeek());
        $last7DaysTotal = $last7Days->sum('quantity');
        $last7DaysDailyAverage = $last7DaysTotal / 7;
        // $itemInsights->push([
        //     'lastWeekTotal' => $lastWeekTotal, 
        //     'lastWeekdailyAverage' => $lastWeekdailyAverage,
        // ]);

        $last14Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(2));
        $last14DaysTotal = $last14Days->sum('quantity');
        $last14DaysDailyAverage = $last14DaysTotal / 14;
        // $itemInsights->push([
        //     'lastTwoWeeksTotal' => $lastTwoWeeksTotal, 
        //     'lastTwoWeeksdailyAverage' => $lastTwoWeeksdailyAverage,
        // ]);

        $last21Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(3));
        $last21DaysTotal = $last21Days->sum('quantity');
        $last21DaysDailyAverage = $last21DaysTotal / 21;
        // $itemInsights->push([
        //     'lastThreeWeeksTotal' => $lastThreeWeeksTotal, 
        //     'lastThreeWeeksdailyAverage' => $lastThreeWeeksdailyAverage,
        // ]);

        $last28Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(4));
        $last28DaysTotal = $last28Days->sum('quantity');
        $last28DaysDailyAverage = $last28DaysTotal / 28;

        
        $itemInsights = collect([
            'item_id' => $item->id,
            'last7DaysTotal' => $last7DaysTotal, 
            'last7DaysDailyAverage' => $last7DaysDailyAverage,
            'last14DaysTotal' => $last14DaysTotal, 
            'last14DaysDailyAverage' => $last14DaysDailyAverage,
            'last21DaysTotal' => $last21DaysTotal, 
            'last21DaysDailyAverage' => $last21DaysDailyAverage,
            'last28DaysTotal' => $last28DaysTotal, 
            'last28DaysDailyAverage' => $last28DaysDailyAverage
        ]);
        
        // $itemInsights->push([
        //     'lastWeekTotal' => $lastWeekTotal, 
        //     'lastWeekdailyAverage' => $lastWeekdailyAverage,
        //     'lastTwoWeeksTotal' => $lastTwoWeeksTotal, 
        //     'lastTwoWeeksdailyAverage' => $lastTwoWeeksdailyAverage,
        //     'lastThreeWeeksTotal' => $lastThreeWeeksTotal, 
        //     'lastThreeWeeksdailyAverage' => $lastThreeWeeksdailyAverage,
        //     'lastFourWeeksTotal' => $lastFourWeeksTotal, 
        //     'lastFourWeeksdailyAverage' => $lastFourWeeksdailyAverage
        // ]);
            // dd($itemInsights);
            return $itemInsights;
        // return new CartItemInventoryResource($itemInsights);
        // return CartItemInventoryResource::collection($itemInsights);
    }
}