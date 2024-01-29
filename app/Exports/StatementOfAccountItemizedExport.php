<?php

namespace App\Exports;

use App\Enums\CompanyDetailType;
use App\Enums\UnitOfMeasurement;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\CompanyDetail;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection as SupportCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StatementOfAccountItemizedExport implements FromCollection, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles, ShouldAutoSize, ShouldQueue
{
    use Exportable;

    public Collection $collection;

    public $state;

    public $startDate, $endDate;

    public $collectionTransactionItemCount;

    public $collectionGroupId, $soaNos;

    protected function getCompanyAddress(): ?string
    {
        return CompanyDetail::select('content')
            ->where('type', CompanyDetailType::ADDRESS)
            ->pluck('content')->first();
    }

    protected function getCompanyProvince(): ?string
    {
        return CompanyDetail::select('content')
            ->where('type', CompanyDetailType::PROVINCE)
            ->pluck('content')->first();
    }

    protected function getCustomerName(): string
    {
        return Customer::selectRaw(
            'COALESCE(company, name, personnel_name) AS customer'
        )
            ->where('id', $this->collection->customer_id)
            ->pluck('customer')
            ->first();
    }

    protected function getHeadings(): array
    {
        return [
            'date' => 'DATE',
            'dr_no' => 'DR NO.',
            'po_no' => 'PO NO.',
            'description' => 'DESCRIPTION',
            'quantity' => 'QTY',
            'unit' => 'UNIT',
            'unit_price' => 'UNIT PRICE',
            'discounted_price' => 'DISCOUNTED PRICE',
            'amount' => 'AMOUNT',
            'remarks' => 'REMARKS'
        ];
    }

    protected function getFooters(float $collectionTransactionItemTotalAmount): array
    {
        return [
            'date' => null,
            'receipt_no' => null,
            'po_no' => null,
            'description' => 'TOTAL AMOUNT:',
            'quantity' => null,
            'unit' => null,
            'unit_price' => null,
            'discounted_price' => null,
            'amount' => $collectionTransactionItemTotalAmount,
            'remarks' => null
        ];
    }

    protected function getCollectionGroupQuery(): HasMany
    {
        $collectionGroups = $this->collection->collectionTransactions()
            ->select('collection_group_id', 'source_id', 'source_type')
            ->where('source_type', Cart::class);

        if (checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate)) {
            $collectionGroups = $collectionGroups->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        if (CollectionGroup::where('id', $this->collectionGroupId)->exists()) {
            $collectionGroups = $collectionGroups->where('collection_group_id', $this->collectionGroupId);
        }

        return $collectionGroups;
    }

    protected function getCollectionGroups(): SupportCollection
    {
        $collectionGroups = $this->getCollectionGroupQuery();
        return $collectionGroups->get()->groupBy('collection_group_id')
            ->map(function ($item) {
                return $item->pluck('source_id');
            });
    }

    protected function getCollectionGroupIds(): SupportCollection
    {
        return $this->getCollectionGroupQuery()
            ->whereNotNull('collection_group_id')
            ->distinct('collection_group_id')
            ->pluck('collection_group_id')
            ->unique();
    }

    protected function generateSoaNoGroup(?string $soaNo)
    {
        $soaNo = $soaNo ? 'Statement of Account No: ' . $soaNo : 'No SOA Number Attached';
        return collect([[$soaNo, null, null, null, null, null, null, null]]);
    }

    public function forCollection(Collection $collection)
    {
        $this->collection = $collection;
        return $this;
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

    public function forCollectionGroup(?string $collectionGroupId)
    {
        $this->collectionGroupId = $collectionGroupId;
        return $this;
    }

    public function getCollectionTransactionItems(): SupportCollection
    {
        $collectionGroups = $this->getCollectionGroups();

        $transactionItems = collect();

        $collectionTransactionItemTotalAmount = 0;

        $transactionItems->push($this->getHeadings());

        foreach ($collectionGroups as $soaNo => $cartIds) {
            $transactionItems = collect($transactionItems->merge($this->generateSoaNoGroup($soaNo))->all());

            foreach ($carts = Cart::whereIn('id', $cartIds)->get() as $cart) {
                $receiptNo = collect([$cart->dr_number, $cart->si_number])
                    ->filter(function ($value) {
                        return $value;
                    })->first();

                $poNumber = $cart->po_number ? $cart->po_number : null;

                $receiptDate = collect([Carbon::parse($cart->receipt_date), Carbon::parse($cart->created_at)])
                    ->filter(function ($value) {
                        return $value;
                    })->first();

                foreach ($cartItems = $cart->cartItems()->select(
                    'id',
                    'cart_id',
                    'item_id',
                    'booking_item_id',
                    'quantity',
                    'price',
                    'item_discount',
                    'is_item_discount_percentage',
                    'discount'
                )->get() as $cartItem) {
                    foreach ($cartItem->sizes as $key => $cartItemSize) {
                        if ($key != 0) {
                            $receiptNo = null;
                        }

                        $collectionTransaction = CollectionTransaction::where('source_type', get_class($cart))->where('source_id', $cart->id)->first();
                        $collectionTransactionItemTotalAmount += $cartItemSizeTotalAmount
                            = ($cartItemSize->total_quantity * $cartItem->unit_price_with_discount);

                        $transactionItems->push([
                            'date' => Date::dateTimeToExcel($receiptDate),
                            'receipt_no' => $receiptNo,
                            'po_number' => $poNumber,
                            'description' => object_get($cartItem->item, 'name'),
                            'quantity' => object_get($cartItemSize->pivot, 'total'),
                            'unit' => $cartItemSize->unit_of_measurement,
                            'unit_price' => $cartItem->taxed_price_with_markup_amount,
                            'discounted_price' => $cartItem->unit_price_with_discount,
                            'amount' => $cartItemSizeTotalAmount,
                            'remarks' => $collectionTransaction->remarks
                        ]);
                    }

                    if ($cartItem->sizes()->exists()) {
                        $receiptNo = null;
                    }

                    if ($cartItem->quantity_by_piece) {
                        $collectionTransactionItemTotalAmount += $cartItemSizeTotalAmount
                            = ($cartItem->quantity_by_piece * $cartItem->unit_price_with_discount);

                        $transactionItems->push([
                            'date' => Date::dateTimeToExcel($receiptDate),
                            'receipt_no' => $receiptNo,
                            'po_number' => $poNumber,
                            'description' => object_get($cartItem->item, 'name'),
                            'quantity' => $cartItem->quantity_by_piece,
                            'unit' => UnitOfMeasurement::PIECE,
                            'unit_price' => $cartItem->taxed_price_with_markup_amount,
                            'discounted_price' => $cartItem->unit_price_with_discount,
                            'amount' => $cartItemSizeTotalAmount,
                            'remarks' => $collectionTransaction->remarks
                        ]);
                    }
                }
            }
        }

        $transactionItems->push($this->getFooters($collectionTransactionItemTotalAmount));

        return $transactionItems;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): SupportCollection
    {
        $collectionTransactionItems = $this->getCollectionTransactionItems();
        $this->collectionTransactionItemCount = $collectionTransactionItems->count();
        return $collectionTransactionItems;
    }

    public function startCell(): string
    {
        return 'A9';
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_DATE_XLSX15,
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $endingCell = $this->collectionTransactionItemCount + 8;
        $footerRow = 'A' . $endingCell . ':J' . $endingCell;

        $sheet->mergeCells('A1:C1')->setCellValue('A1', 'MAJB TRADING');
        $sheet->mergeCells('H1:J1')->setCellValue('H1', 'STATEMENT OF ACCOUNT');
        $sheet->mergeCells('A2:C2')->setCellValue('A2', $this->getCompanyAddress());
        $sheet->mergeCells('A3:C3')->setCellValue('A3', $this->getCompanyProvince());
        $sheet->setCellValue('I3', 'SOA DATE');
        $sheet->setCellValue('I4', 'SOA NO.');
        $sheet->setCellValue('J3', Carbon::today()->format('d/m/Y'));
        $sheet->setCellValueExplicit('J4', $soaNos = $this->getCollectionGroupIds()->implode(', '), DataType::TYPE_STRING);
        $sheet->setCellValue('A6', 'Bill To:');
        $sheet->mergeCells('B6:C6')->setCellValue('B6', $this->getCustomerName());

        $labelCell = $endingCell + 2;
        $valueCell = $labelCell + 2;
        $labelColumns = 'A' . $labelCell . ':G' . $labelCell;
        $valueColumns = 'A' . $valueCell . ':G' . $valueCell;

        $sheet->setCellValue('A' . $labelCell, 'PREPARED BY:');
        $sheet->setCellValue('A' . $valueCell, NULL);
        $sheet->setCellValue('C' . $labelCell, 'CHECKED BY:');
        $sheet->setCellValue('C' . $valueCell, NULL);
        $sheet->setCellValue('D' . $labelCell, 'CERTIFIED CORRECT BY:');
        $sheet->setCellValue('D' . $valueCell, NULL);
        $sheet->mergeCells('E' . $labelCell . ':F' . $labelCell)
            ->setCellValue('E' . $labelCell, 'APPROVED BY:');
        $sheet->mergeCells('E' . $valueCell . ':F' . $valueCell)
            ->setCellValue('E' . $valueCell, NULL);
        $sheet->setCellValue('I' . $labelCell, 'RECEIVED BY:');
        $sheet->setCellValue('I' . $valueCell, NULL);

        return [
            'A:J' => [
                'font' => ['size' => 8, 'name' => 'Cambria'],
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]
            ],
            'C' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]],
            'D' . $endingCell => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]],
            'F:H' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
            'A1:C1' => [
                'font' => ['size' => 14],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFEEECE1']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
            ],
            'A2:C2' => [
                'font' => ['size' => 9],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
            ],
            'A3:C3' => [
                'font' => ['size' => 9],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
            ],
            'A6:B6' => ['font' => ['size' => 10]],
            'H1:J1' => [
                'font' => [
                    'size' => 11, 'color' => ['argb' => 'FF00AEEF'],
                    'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER],
                ]
            ],
            'A9:J9' => [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF3C5291']],
                'font' => ['color' => ['argb' => Color::COLOR_WHITE], 'size' => '9', 'bold' => 'true'],
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]
            ],
            $footerRow => ['font' => ['color' => ['argb' => Color::COLOR_BLACK], 'size' => '10', 'bold' => 'true']],
            $labelColumns => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]],
            $valueColumns => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]]
        ];
    }

    public function headings(): array
    {
        return $this->getHeadings();
    }
}
