<?php

namespace App\Exports;

use App\Models\Cart;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class InvoiceExport implements FromView, ShouldAutoSize
{
    private Cart $cart;

    public function __construct($cart)
    {
        $this->cart = $cart;
    }

    public function view(): View
    {
        return view('export.invoice', [
            'cart' => $this->cart
        ]);
    }
}
