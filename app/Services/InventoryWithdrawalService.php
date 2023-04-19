<?php declare(strict_types = 1);

namespace App\Services;

use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use Carbon\Carbon;

class InventoryWithdrawalService
{
    public function inventoryWithdrawalItemInsights($item_id)
    {
        $item = Item::find($item_id);

        $last7Days = InventoryWithdrawalItem::where('item_id', $item->id)
            ->whereHas('inventoryWithdrawal', function ($query) {
                $query->where('is_submitted', 1);
            })->whereDate('created_at', '>=', today()->subDays(7));
        $last7DaysTotal = $last7Days->sum('quantity');
        $last7DaysDailyAverage = $last7DaysTotal / 7;

        $last14Days = InventoryWithdrawalItem::where('item_id', $item->id)
            ->whereHas('inventoryWithdrawal', function ($query) {
                $query->where('is_submitted', 1);
            })->whereDate('created_at', '>=', today()->subDays(14));
        $last14DaysTotal = $last14Days->sum('quantity');
        $last14DaysDailyAverage = $last14DaysTotal / 14;

        $last21Days = InventoryWithdrawalItem::where('item_id', $item->id)
            ->whereHas('inventoryWithdrawal', function ($query) {
                $query->where('is_submitted', 1);
            })->whereDate('created_at', '>=', today()->subDays(21));
        $last21DaysTotal = $last21Days->sum('quantity');
        $last21DaysDailyAverage = $last21DaysTotal / 21;

        $last28Days = InventoryWithdrawalItem::where('item_id', $item->id)
            ->whereHas('inventoryWithdrawal', function ($query) {
                $query->where('is_submitted', 1);
            })->whereDate('created_at', '>=', today()->subDays(28));
        $last28DaysTotal = $last28Days->sum('quantity');
        $last28DaysDailyAverage = $last28DaysTotal / 28;
        
        $inventoryWithdrawalItemInsights = collect([
            'item_id' => $item->id,
            'last7DaysTotal' => $last7DaysTotal, 
            'last7DaysDailyAverage' => $last7DaysDailyAverage,
            'last14DaysTotal' => $last14DaysTotal, 
            'last14DaysDailyAverage' => $last14DaysDailyAverage,
            'last21DaysTotal' => $last21DaysTotal, 
            'last21DaysDailyAverage' => $last21DaysDailyAverage,
            'last28DaysTotal' => $last28DaysTotal, 
            'last28DaysDailyAverage' => $last28DaysDailyAverage,
        ]);
        
        return $inventoryWithdrawalItemInsights;
    }
}