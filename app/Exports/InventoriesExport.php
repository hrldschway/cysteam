<?php

namespace App\Exports;

use App\Models\Inventory;
use App\Models\Item;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Str;

class InventoriesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $fileName;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->fileName = $this->generateFileName();
        $this->request = $request;
    }

    private function generateFileName()
    {
        return '(' . date('F j, Y') . ') inventories.xlsx';
    }

    public function query()
    {
        $selectedBrand = $this->request->selectedBrand;

        return Inventory::select(DB::raw('items.id, inventories.item_id, SUM(quantity) as quantity'))
            ->join('items', 'items.id', '=', 'inventories.item_id')
            ->groupBy('items.id', 'inventories.item_id')
            ->when($selectedBrand != 'All', function($query) use($selectedBrand) {
                $query->whereHas('item', function($query) use($selectedBrand) {
                    $query->whereHas('brand', function($query) use($selectedBrand) {
                            $query->whereId($selectedBrand);
                    });
                });
            })
            ->orderBy('items.id');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item',
            'Box Code',
            'Package Code',
            'Price',
            'Quantity',
        ];
    }

    public function map($inventory): array
    {
        $item = $inventory->item;
        $latestItem = $item ? $item->inventoryHistories()->where(function ($query) {
            $query->where('quantity', '>', 0)
                ->where('purchase_price', '>', 0);
        })->latest()->first() : null;

        return [
            $inventory->id,
            $inventory->item ? $inventory->item->name_with_brand : null,
            $inventory->item ? $inventory->item->box_code : null,
            $inventory->item ? $inventory->item->package_code : null,
            $latestItem->purchase_price ?? 0,
            $inventory->quantity ? $inventory->quantity : '0',
        ];
    }
}
