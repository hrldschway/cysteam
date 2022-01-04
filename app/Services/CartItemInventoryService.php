<?php declare(strict_types = 1);

namespace App\Services;

use App\Models\CartItemInventory;
use App\Models\Item;
use Carbon\Carbon;

class CartItemInventoryService
{
    public function itemInsights($item_id)
    {
        $item = Item::find($item_id);

        $remainingStock = $item->inventories->sum('quantity');
        $sellingPrice = $item->price;
        $latestRecord = CartItemInventory::where('item_id', $item->id)->latest()->first();
        $lastSoldDate = $latestRecord ? Carbon::parse($latestRecord->created_at)->format('F j, Y') : null;

        $last7Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeek());
        $last7DaysTotal = $last7Days->sum('quantity');
        $last7DaysDailyAverage = $last7DaysTotal / 7;

        $last14Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(2));
        $last14DaysTotal = $last14Days->sum('quantity');
        $last14DaysDailyAverage = $last14DaysTotal / 14;

        $last21Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(3));
        $last21DaysTotal = $last21Days->sum('quantity');
        $last21DaysDailyAverage = $last21DaysTotal / 21;

        $last28Days = CartItemInventory::where('item_id', $item->id)->whereDate('created_at', '>=', today()->subWeeks(4));
        $last28DaysTotal = $last28Days->sum('quantity');
        $last28DaysDailyAverage = $last28DaysTotal / 28;

        
        $itemInsights = collect([
            'item_id' => $item->id,
            'sellingPrice' => $sellingPrice,
            'remainingStock' => $remainingStock,
            'lastSoldDate' => $lastSoldDate,
            'last7DaysTotal' => $last7DaysTotal, 
            'last7DaysDailyAverage' => $last7DaysDailyAverage,
            'last14DaysTotal' => $last14DaysTotal, 
            'last14DaysDailyAverage' => $last14DaysDailyAverage,
            'last21DaysTotal' => $last21DaysTotal, 
            'last21DaysDailyAverage' => $last21DaysDailyAverage,
            'last28DaysTotal' => $last28DaysTotal, 
            'last28DaysDailyAverage' => $last28DaysDailyAverage
        ]);
        
        return $itemInsights;
    }
}