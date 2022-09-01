<?php

namespace App\Exports;

use App\Enums\PurchaseRequestState;
use App\Enums\UnitOfMeasurement;
use App\Models\PurchaseRequestItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseRequestSummaryExport implements FromCollection, WithHeadings, ShouldAutoSize, ShouldQueue
{
    use Exportable;

    public $state, $startDate, $endDate;

    public function getPurchaseRequestItems()
    {
        $purchaseRequestItems = PurchaseRequestItem::query();
        if (in_array($this->state, PurchaseRequestState::getValues())) {
            $purchaseRequestItems = $purchaseRequestItems->whereHas('purchaseRequest', function ($query) {
                $query->where('state', $this->state);
            });
        }
        if ($this->startDate && $this->endDate) {
            $purchaseRequestItems = $purchaseRequestItems->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        return $purchaseRequestItems->get();
    }

    public function forState(?string $state)
    {
        $this->state = $state;
        return $this;
    }

    public function forDates(?string $startDate, ?string $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        return $this;
    }

    public function collection(): Collection
    {
        $purchaseRequestIds = $this->getPurchaseRequestItems()->groupBy('purchase_request_id');

        $itemSizes = collect();

        foreach ($purchaseRequestIds as $purchaseRequestItems) {
            foreach ($purchaseRequestItems as $key => $purchaseRequestItem) {
                $purchaseRequestId = null;
                if ($key == 0) {
                    $purchaseRequestId = Str::padLeft($purchaseRequestItem->purchase_request_id, 6, 0);
                }

                foreach ($purchaseRequestItem->sizes as $key => $purchaseRequestItemSize) {
                    if (!$key == 0) {
                        $purchaseRequestId = null;
                    }

                    $itemSizes->push([
                        $purchaseRequestId,
                        $purchaseRequestItem->created_at->format('d/m/Y'),
                        $purchaseRequestItem->purchaseRequest->state,
                        object_get($purchaseRequestItem->purchaseRequest->user, 'name'),
                        null,
                        object_get($purchaseRequestItem->item, 'name'),
                        object_get($purchaseRequestItemSize->pivot, 'total'),
                        $purchaseRequestItemSize->unit_of_measurement,
                        null,
                    ]);
                }

                if ($purchaseRequestItem->sizes()->exists()) {
                    $purchaseRequestId = null;
                }

                if ($purchaseRequestItem->piece_quantity) {
                    $itemSizes->push([
                        $purchaseRequestId,
                        $purchaseRequestItem->created_at->format('d/m/Y'),
                        $purchaseRequestItem->purchaseRequest->state,
                        object_get($purchaseRequestItem->purchaseRequest->user, 'name'),
                        null,
                        object_get($purchaseRequestItem->item, 'name'),
                        $purchaseRequestItem->piece_quantity,
                        UnitOfMeasurement::PIECE,
                        null
                    ]);
                }
            }
        }

        return $itemSizes;
    }

    public function headings(): array
    {
        return [
            'PR #',
            'PR DATE',
            'STATUS',
            'REQUESTED BY',
            'PO #',
            'DESCRIPTION',
            'QTY',
            'UNIT',
            'LOCATION'
        ];
    }
}
