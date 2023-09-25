<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use App\Models\Size;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class InventoryWithdrawalService
{
    use GeneralInventorable;

    public function saveInventoryWithdrawalItem(array $attributes, array $selectedSizes)
    {
        try {
            DB::beginTransaction();
            $inventoryWithdrawalItem = InventoryWithdrawalItem::firstOrNew([
                'inventory_withdrawal_id' => Arr::get($attributes, 'inventory_withdrawal_id'),
                'item_id' => Arr::get($attributes, 'item_id'),
            ]);
            $inventoryWithdrawalItem->quantity = Arr::get($attributes, 'quantity', 0);
            $inventoryWithdrawalItem->cost = Arr::get($attributes, 'cost', 0);
            $inventoryWithdrawalItem->amount = Arr::get($attributes, 'amount', 0);
            $inventoryWithdrawalItem->price = Arr::get($attributes, 'price', 0);
            $inventoryWithdrawalItem->sales = Arr::get($attributes, 'sales', 0);
            $inventoryWithdrawalItem->save();

            $inventoryWithdrawal = $inventoryWithdrawalItem->inventoryWithdrawal;
            $inventoryWithdrawal->total_amount = $inventoryWithdrawal->inventoryWithdrawalItems()
                ->selectRaw('SUM(amount) AS total_amount')
                ->pluck('total_amount')->first();
            $inventoryWithdrawal->total_sales = $inventoryWithdrawal->inventoryWithdrawalItems()
                ->selectRaw('SUM(sales) AS total_sales')
                ->pluck('total_sales')->first();
            $inventoryWithdrawal->save();

            foreach ($selectedSizes as $selectedSize) {
                $currentSize = Size::find($selectedSize['id']);
                $attachedSize = $inventoryWithdrawalItem->sizes()->where('sizes.id', $currentSize->id)->first();
                if ($selectedSize['total'] > 0) {
                    if ($attachedSize) {
                        $attachedSize->pivot->total = $selectedSize['total'];
                        $attachedSize->pivot->save();
                    } else {
                        $inventoryWithdrawalItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                    }
                } elseif ($selectedSize['total'] === 0) {
                    $inventoryWithdrawalItem->sizes()->detach($currentSize);
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }

    public function withdrawItems(InventoryWithdrawal $inventoryWithdrawal)
    {
        try {
            $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems()
                ->whereDoesntHave('generalInventory')->get();
            foreach ($inventoryWithdrawalItems as $inventoryWithdrawalItem) {
                if ($inventoryWithdrawalItem->item->costing_method == CostingMethod::FIFO) {
                    $inventories = $inventoryWithdrawalItem->item->inventories->sortBy('purchase_date');
                } else {
                    $inventories = $inventoryWithdrawalItem->item->inventories->sortByDesc('purchase_date');
                }

                if ($inventoryWithdrawalItem->quantity > $inventories->sum('quantity')) {
                    return response()->json([
                        'type' => 'error',
                        'message' => $inventoryWithdrawalItem->item->name . ' only have remaining quantity of ' . $inventories->sum('quantity') . ' pc/s.'
                    ], 500);
                }

                if ($inventories->sum('quantity') <= 0) {
                    return response()->json([
                        'type' => 'error',
                        'message' => $inventoryWithdrawalItem->item->name . ' is currently out of stock.'
                    ]);
                }

                DB::beginTransaction();
                $this->generateGeneralInventory($inventoryWithdrawalItem, GeneralInventoryType::CREDIT());
                $quantity = $inventoryWithdrawalItem->quantity;
                // Todo: Store source of inventory. Create new table: inventory_withrawal_item_inventories
                // Ticket: https://gitlab.com/cyrusjayson.dev/business-system/-/issues/983
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $quantity) {
                        $removeQuantity = $inventory->quantity - $quantity;
                        $quantity = 0;
                    } else {
                        $removeQuantity = 0;
                        $quantity = $quantity - $inventory->quantity;
                    }
                    $inventory->quantity = $removeQuantity;
                    $inventory->save();
                    if ($quantity === 0) {
                        continue;
                    }
                }
                DB::commit();
            }

            $inventoryWithdrawal->is_submitted = true;
            $inventoryWithdrawal->save();
            return response()->json([
                'type' => 'status',
                'message' => 'Inventory withdrawal item/s was submitted!'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
            return response()->json([
                'type' => 'error',
                'message' => 'Failed to submit inventory withdrawal. Please check if the quantity of the items are sufficient.'
            ]);
        }
    }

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
