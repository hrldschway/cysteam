<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Enums\CartState;
use App\Models\User;

class ReportController extends Controller
{
    public function receipt()
    {
        $carts = Cart::where('state', CartState::COMPLETED)->orderByDesc('id', 'desc')->paginate(15);

        return view('reports.receipts', compact('carts'));
    }

    public function receiptDetail(Cart $cart)
    {
        return view('reports.details.receipt_detail', compact('cart'));
    }

    public function employeeSales()
    {
        $users = User::whereHas('carts')->paginate(15);

        return view('reports.employee_sales', compact('users'));
    }
}
