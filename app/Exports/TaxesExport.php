<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Cart;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;

class TaxesExport implements FromQuery, Responsable, WithHeadings, WithMapping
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
    private $fileName = 'taxes.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Cart::where('state', CartState::COMPLETED)
                    ->when($this->request->filter == 'range', function ($query) {
                        $query->whereDate('created_at', '>=' , $this->request->start)
                            ->whereDate('created_at', '<=' , $this->request->end);
                    })->when($this->request->filter == 'today', function ($query) {
                        $query->whereDate('created_at', now());
                    })->orderByDesc('id');
        
        // Cart::whereHas('cartItems', function ($query) {
        //     $query->where('discount', '>', 0);
        //     })->when($this->request->filter == 'range', function ($query) {
        //         $query->whereDate('created_at', '>=' , $this->request->start)
        //                 ->whereDate('created_at', '<=' , $this->request->end);
        //     })->when($this->request->filter == 'today', function ($query) {
        //         $query->whereDate('created_at', now());
        //     });
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Receipt Number',
            'Customer',
            'Vatable Sales',
            'Vat Amount',
            'Date'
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
            $cart->customer ? $cart->customer->company : "",
            $cart->vatable_sales,
            $cart->vat_amount,
            $cart->created_at
        ];
    }
}
