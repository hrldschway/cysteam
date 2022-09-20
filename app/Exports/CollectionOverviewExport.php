<?php

namespace App\Exports;

use App\Models\Collection;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class CollectionOverviewExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    use Exportable;

    // private Request $request;

    // public function __construct(Request $request)
    // {
    //     $this->request = $request;
    // }

     /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Collection.xlsx';

    protected function getCollectionsQuery() {
        return Collection::whereHas('customer')->where('balance', '>', 0)->orderByDesc('balance');
    }

    protected function getCollectionCount() 
    {
        return $this->getCollectionsQuery()->count();
    }

    public function query()
    {
        return $this->getCollectionsQuery();
    }

    public function styles(Worksheet $sheet)
    {
        $totalReceivables = Collection::sum('balance');
        $endingCell = $this->getCollectionCount() + 2;

        $sheet->setCellValue('A' . $endingCell, 'Total Collections');
        $sheet->setCellValue('B' . $endingCell, $totalReceivables);

        return [
            $endingCell => [
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER],
                'font' => ['bold' => true]
            ]
        ];
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Customer',
            'Balance',
            'Last Payment',
            'Last Payment at',
            'Paymment Terms',
            'Credit Limit',
        ];
    }

    /**
     * @var \App\Models\Collection $collection
     *
     * @return array
     */
    public function map($collection): array
    {
        return [
            $collection->customer->company,
            $collection->balance,
            $collection->last_payment,
            $collection->last_payment_at,
            $collection->customer->payment_terms,
            $collection->customer->credit_limit,
        ];
    }
}
