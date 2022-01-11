<?php

namespace App\Exports;

use App\Models\Pricing;
use App\Models\PricingItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PricingExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $pricing;

    public function __construct(Pricing $pricing)
    {
        $this->pricing = $pricing;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'item_price.xlsx';

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return PricingItem::query()->where('pricing_id', $this->pricing->id)->orderBy('created_at');
    }

    public function headings(): array
    {
        return [
            'Item Name',
            'Price',
        ];
    }

    /**
     * @var \App\Models\Item $item
     *
     * @return array
     */
    public function map($pricingItem): array
    {
        $brand = $pricingItem->item->brand ? ' (' . $pricingItem->item->brand->name . ')' : '';
        $item = $pricingItem->item->name . $brand;

        $discountedPrice = $pricingItem->item->price_with_tax;

        if ($pricingItem->is_percentage){
            $discountedPrice = $discountedPrice - ($discountedPrice * ($pricingItem->discount / 100));
        } else {
            $discountedPrice = $discountedPrice - $pricingItem->discount;
        }
        
        return [
            $item,
            round($discountedPrice, 2),
        ];
    }
}
