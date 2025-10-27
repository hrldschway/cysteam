<?php declare(strict_types = 1);

namespace App\Services;

use App\Models\CartItem;
use App\Models\CartItemInventory;
use App\Models\Inventory;
use App\Models\Item;
use Carbon\Carbon;

class CartItemInventoryService
{
    public function itemInsights($item_id)
    {
        $item = Item::withTrashed()->findOrFail($item_id);

        $remainingStock = $item->inventories->sum('quantity');
        $sellingPrice = $item->price;
        $latestRecord = CartItem::where('item_id', $item->id)->latest()->first();
        $lastSoldDate = $latestRecord ? Carbon::parse($latestRecord->receipt_date)->format('F j, Y') : null;
        $lastPurchaseRecord = Inventory::whereItemId($item->id)->latest('purchase_date')->first();
        $lastPurchaseDate = $lastPurchaseRecord ? Carbon::parse($lastPurchaseRecord->purchase_date)->format('F j, Y') : null;

        $last7Days = CartItem::where('item_id', $item->id)->where('item_id', $item->id)->whereDate('receipt_date', '>=', today()->subDays(7));
        $last7DaysTotal = $last7Days->sum('quantity');
        $last7DaysDailyAverage = $last7DaysTotal / 7;

        $last14Days = CartItem::where('item_id', $item->id)->where('item_id', $item->id)->whereDate('receipt_date', '>=', today()->subDays(14));
        $last14DaysTotal = $last14Days->sum('quantity');
        $last14DaysDailyAverage = $last14DaysTotal / 14;

        $last21Days = CartItem::where('item_id', $item->id)->where('item_id', $item->id)->whereDate('receipt_date', '>=', today()->subDays(21));
        $last21DaysTotal = $last21Days->sum('quantity');
        $last21DaysDailyAverage = $last21DaysTotal / 21;

        $last28Days = CartItem::where('item_id', $item->id)->where('item_id', $item->id)->whereDate('receipt_date', '>=', today()->subDays(28));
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
            'last28DaysDailyAverage' => $last28DaysDailyAverage,
            'lastPurchaseDate' => $lastPurchaseDate
        ]);
        
        return $itemInsights;
    }
}