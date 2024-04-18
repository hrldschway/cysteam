<?php

namespace App\Exports;

use App\Enums\PaymentType;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DisbursementExport implements FromQuery, Responsable, WithHeadings, WithColumnFormatting, WithMapping, ShouldAutoSize
{
    use Exportable;
    
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Disbursements.xlsx';

    public function query()
    {
        $query = Disbursement::query();

        if (checkIfValidDate($this->request->start) && checkIfValidDate($this->request->end)) {
            $query->whereBetween('disburse_at', [$this->request->start, $this->request->end]);
        }

        return $query->orderByDesc('id');
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
        ];
    }

    public function headings(): array
    {
        return [
            'Partner',
            'PO Number',
            'Reference',
            'Particulars',
            'Mode of Payment',
            'Amount',
            'Disburse At',
            'Remarks'
        ];
    }

    /**
     * @var \App\Models\Disbursement $disbursement
     *
     * @return array
     */
    public function map($disbursement): array
    {
        $supplier = Supplier::find($disbursement->partner_id); 
        $payableTransaction = PayableTransaction::find($disbursement->payable_transaction_id);
        $purchaseOrder = PurchaseOrder::find($payableTransaction->source_id);
        $customer = Customer::find($disbursement->partner_id);
        $employee = Employee::find($disbursement->partner_id);
        $disbursementPayableTransaction = PayableTransaction::where('source_type', get_class($disbursement))->where('source_id', $disbursement->id)->first();

        $partnerName = '';
        $modeOfPayment = '';

        switch ($disbursement->partner_type) {
            case Customer::class:
                $partnerName = $customer->name;
                break;
            case Supplier::class:
                $partnerName = $supplier->name;
                break;
            case Employee::class:
                $partnerName = $employee->full_name;
                break;
        }

        switch ($disbursement->mode_of_payment) {
            case PaymentType::CASH:
                $modeOfPayment = PaymentType::CASH;
                break;
            case PaymentType::CHECK:
                $modeOfPayment = 'Check #' . $disbursement->check_number;
                break;
            case PaymentType::ONLINE:
                $modeOfPayment = PaymentType::ONLINE;
                break;
        }

        return [
            $partnerName,
            $purchaseOrder->purchase_order_no ?? '',
            $disbursement->reference,
            $disbursement->particulars,
            $modeOfPayment,
            $disbursement->amount,
            $disbursement->disburse_at ? date('m/d/Y', strtotime($disbursement->disburse_at )) : date('m/d/Y', strtotime($disbursement->created_at )),
            $disbursementPayableTransaction->remarks
        ];
    }
}
