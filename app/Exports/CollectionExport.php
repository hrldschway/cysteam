<?php

namespace App\Exports;

use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Debt;
use App\Models\Payment;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CollectionExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    private Collection $collection;

    private $selectedFilter;

    private $selectedCollectionGroup;

    public function __construct($collection, $selectedFilter = 'All', $selectedCollectionGroup = 'All', Request $request)
    {
        $this->request = $request;
        $this->collection = $collection;
        $this->selectedFilter = Str::lower($selectedFilter);
        $this->selectedCollectionGroup = $selectedCollectionGroup;
    }

    private $fileName = 'collection.xlsx';

    public function query()
    {
        $export = $this->collection->collectionTransactions()
            ->when($this->selectedFilter == 'payment', function ($query) {
                $query->where('source_type', Payment::class);
            })->when($this->selectedFilter == 'unpaid', function ($query) {
                $query->where('balance', '!=', 0)
                    ->where('source_type', '!=', Payment::class);
            })
            ->when($this->request->startDate != null, function ($query) {
                $query->whereDate('created_at', '>=', $this->request->startDate);
            })
            ->when($this->request->startDate != null, function ($query) {
                $query->whereDate('created_at', '<=', $this->request->endDate);
            })
            ->when($this->selectedCollectionGroup != 'All', function ($query) {
                $query->where('collection_group_id', $this->selectedCollectionGroup);
            })
            ->orderByDesc('created_at');

        return $export;
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Extension Name',
            'Transaction',
            'Reference Number',
            'Collection Group',
            'Amount',
            'Balance',
            'Due Date',
            'Created At',
        ];
    }

    protected function getSource($sourceClass) {
        return class_basename($sourceClass);
    }

    public function map($collectionTransaction): array
    {
        switch ($collectionTransaction->source_type) {
            case Cart::class:
                $transaction = 'Cart(' . $collectionTransaction->id . ')';
                $collectionGroup = $collectionTransaction->collectionGroup->name;
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                if ($collectionTransaction->source->si_number) {
                    $referenceNumber = 'SI No.:  ' . $collectionTransaction->source->si_number;
                } elseif ($collectionTransaction->source->dr_number) {
                    $referenceNumber = 'DR No.:  ' . $collectionTransaction->source->dr_number;
                } else {
                    $referenceNumber = 'Ref No.:  ' . $collectionTransaction->source->reference_number;
                }
                break;
            case Debt::class:
                $transaction = 'Debt(' . $collectionTransaction->id . ')';
                $collectionGroup = $collectionTransaction->collectionGroup->name;
                $amount = $collectionTransaction->amount;
                $balance = $collectionTransaction->balance;
                $referenceNumber = '';
                break;
            case Payment::class:
                $transaction = 'Payment';
                $collectionGroup = $collectionTransaction->collectionGroup->name;
                $amount = -$collectionTransaction->amount;
                $balance = '';

                $reference = CollectionTransaction::find($collectionTransaction->reference_id);
                $source = $this->getSource($reference->source_type);
                $referenceNumber = 'Payment to ' . $source . "(" . $collectionTransaction->reference_id . ")";
                break;
        }

        return [
            $this->collection->customer->company,
            $this->collection->customer->extension_name ? $this->collection->customer->extension_name : ' ',
            $transaction,
            $referenceNumber,
            $collectionGroup,
            $amount,
            $balance,
            $collectionTransaction->due_date_at,
            $collectionTransaction->created_at,
        ];
    }
}
