<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PurchaseDashboardController extends Controller
{
    public function index()
    {     
        $totalDuePurchaseOrders = PurchaseOrder::where('due_date_at', '>=', Carbon::today()->toString())->where('is_paid', false)->paginate(7, ['*'], 'total_purchase_order_page');

        $deliveryTodays = PurchaseOrder::where('expected_delivery_at', Carbon::today())->where('is_paid', false)->paginate(7, ['*'], 'delivery_today_page');

        $receiptEntries = PurchaseOrder::where('state', PurchaseOrderState::IN_PROGRESS)->paginate(7, ['*'], 'receipt_entry_page');
        
        return view('purchase_dashboard.index', compact('totalDuePurchaseOrders', 'deliveryTodays', 'receiptEntries'));
    }
}
