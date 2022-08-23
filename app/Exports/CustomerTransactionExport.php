<?php

namespace App\Exports;

use App\Models\Cart;
use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomerTransactionExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;
    
    private Request $request;

    private $customerId;

    public function __construct(Request $request)
    {
        // $this->request = $request;
        $this->customerId = $request->customerId;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Customers-Transactions.xlsx';

    public function query()
    {
        return Cart::query()->where('customer_id', $this->customerId)->orderByDesc('created_at');
    }

    public function headings(): array
    {
        // $customer = Customer::find($this->customerId);
        return [
            // $customer->company, 
            'Receipt No.',
            'SI/DR No.',
            'Employee',
            'Total Sales',
            'Payment Type',
            'Receipt Date'
        ];
    }

    /**
     * @var \App\Models\Cart $cart
     *
     * @return array
     */
    public function map($cart): array
    {

        return [
            $cart->reference_number,
            $cart->si_number ? $cart->si_number : $cart->dr_number,
            $cart->user->name,
            $cart->total_sales,
            $cart->payment_type,
            $cart->receipt_date ? date('m/d/Y', strtotime($cart->receipt_date )) : date('m/d/Y', strtotime($cart->created_at )),
        ];
    }
}
