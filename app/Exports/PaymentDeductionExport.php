<?php

namespace App\Exports;

use App\Models\Deduction;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PaymentDeductionExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;
    
    private $fileName;
    private $start;
    private $end;

    public function __construct(Request $request)
    {
        $this->start = $request->start;
        $this->end = $request->end;
        $this->fileName = 'payment-deduction' . $this->start . '-' . $this->end . '.xlsx';
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    public function getFileName()
    {
        return $this->fileName;
    }

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return WalletTransaction::whereHas('payment', function ($query) {
            $query->whereBetween('date', [$this->start, $this->end])->orderByDesc('date');
        });
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
        ];
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Type',
            'Amount',
            'Payment Type',
            'Date'
        ];
    }

    /**
     * @var \App\Models\WalletTransaction $walletTransaction
     *
     * @return array
     */
    public function map($walletTransaction): array
    {
        $type = '';

        if ($walletTransaction->source_type == 'App\Models\Deduction') {
            $deduction = Deduction::find($walletTransaction->source_id);
            $type = preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($walletTransaction->source_type)) . ' ' . '(' . $deduction->deductionType->title . ')';
        } else {
            $type = preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($walletTransaction->source_type));
        }
        
        return [
            $walletTransaction->payment->customer->name,
            $type,
            $walletTransaction->amount,
            $walletTransaction->payment->payment_type,
            Carbon::parse($walletTransaction->payment->date)->format('F j, Y')
        ];
    }
}
