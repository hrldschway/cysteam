<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\User;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalesByChannelOfSupplier extends BaseChart
{
    public ?string $name = 'sales_by_channel_of_supplier';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $user = Auth::user();
        if ($request->userId) {
            $user = User::find($request->userId);
        }

        $start = now();
        $end = now();

        if (!$request->start && !$request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $channels = DB::table('customer_categories')
                        ->selectRaw('customer_categories.id, customer_categories.category, SUM(receipt_items.total_amount) as total_sales')
                        ->join('customers', 'customers.municipality_id', '=', 'customer_categories.id')
                        ->join('receipts', function ($query) {
                            $query->on('receipts.customer_id', '=', 'customers.id')
                                ->where('is_first_receipt', true);
                        })->join('receipt_items', 'receipt_items.receipt_id', '=', 'receipts.id')
                        ->join('supplier_items', 'supplier_items.item_id', '=', 'receipt_items.item_id')
                        ->join('suppliers', 'suppliers.id', '=', 'supplier_items.supplier_id')
                        ->join('users', 'users.id', '=', 'suppliers.user_id')
                        ->where('receipts.is_first_receipt', true)
                        ->where('users.id', $user->id)
                        ->whereDate('receipts.created_at', '>=', $startDate)
                        ->whereDate('receipts.created_at', '<=', $endDate)
                        ->where('receipts.state', CartState::COMPLETED)
                        ->groupBy('customer_categories.id', 'customer_categories.category')
                        ->get();

        $labels = [];
        $data = [];

        foreach($channels as $channel) {
            $labels[] = $channel->category;
            $data[] = round($channel->total_sales, 2);
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Area Total Sales ', $data);
    }
}