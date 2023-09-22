<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Enums\PaymentType;
use App\Models\Bank;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Disbursement;
use App\Models\PayableTransaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankTransactionController extends Controller
{
    public function index()
    {
        return view('bank_transaction.index');
    }

    public function transactions()
    {
        return view('bank.transactions');
    }

    public function selectTransactions(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);
        $perPage = 15;
    
        $collectionTransactions = CollectionTransaction::query()
            ->where('source_type', Payment::class)
            ->where('amount', 'LIKE', '%' . $search . '%')
            ->orWhere('id', 'LIKE', '%' . $search . '%')
            ->select('id', 'amount')
            ->orderBy('amount')
            ->paginate($perPage, ['*'], 'page', $page);
    
        $disbursements = Disbursement::query()
            ->where('amount', 'LIKE', '%' . $search . '%')
            ->orWhere('id', 'LIKE', '%' . $search . '%')
            ->select('id', 'amount')
            ->orderBy('amount')
            ->paginate($perPage, ['*'], 'page', $page);

        $carts = Cart::query()
            ->where('state', CartState::COMPLETED)
            ->where('payment_type', PaymentType::CASH)
            ->where('total_sales', 'LIKE', '%' . $search . '%')
            ->orWhere('id', 'LIKE', '%' . $search . '%')
            ->select('id', 'total_sales')
            ->orderBy('total_sales')
            ->paginate($perPage, ['*'], 'page', $page);
    
        $partners = [];
    
        foreach ($collectionTransactions as $collectionTransaction) {
            $partners[] = [
                'id' => $collectionTransaction->id,
                'text' => 'ID #' . $collectionTransaction->id . ' - ' . '₱' . number_format($collectionTransaction->amount, 2),
                'type' => CollectionTransaction::class,
            ];
        }
    
        foreach ($disbursements as $disbursement) {
            $partners[] = [
                'id' => $disbursement->id,
                'text' => 'ID #' . $disbursement->id . ' - ' . '₱' . number_format($disbursement->amount, 2),
                'type' => Disbursement::class,
            ];
        }
    
        foreach ($carts as $cart) {
            $partners[] = [
                'id' => $cart->id,
                'text' => 'ID #' . $cart->id . ' - ' . '₱' . number_format($cart->total_sales, 2),
                'type' => Cart::class,
            ];
        }
    
        $groupedPartners = collect($partners)->groupBy('type');
    
        $options = [];
    
        foreach ($groupedPartners as $type => $group) {
            $optgroup = [
                'text' => $type == CollectionTransaction::class ? 'Payment' : preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($type)),
                'children' => [],
            ];
    
            foreach ($group as $partner) {
                $optgroup['children'][] = [
                    'id' => $partner['id'] . ' ' . ucfirst($type),
                    'text' => $partner['text']
                ];
            }
    
            $options[] = $optgroup;
        }
    
        $hasMorePages = $collectionTransactions->hasMorePages() || $disbursements->hasMorePages() || $carts->hasMorePages();
    
        return response()->json(['results' => $options, 'hasMorePages' => $hasMorePages]);
    }

    public function selectBanks(Request $request)
    {
        $query = Bank::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);
        $items = collect($query->items())
            ->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function selectDisbursements(Request $request)
    {
        $query = Disbursement::query();
    
        $query->select(
            'disbursements.id',
            'disbursements.amount',
            'payable_transactions.source_type'
        )
        ->join('payable_transactions', 'disbursements.payable_transaction_id', '=', 'payable_transactions.id');
    
        if ($request->search) {
            $query->where('disbursements.id', 'LIKE', '%' . $request->search . '%')
                ->orWhere('disbursements.amount', 'LIKE', '%' . $request->search . '%')
                ->orWhere('payable_transactions.source_type', 'LIKE', '%' . $request->search . '%');
        }
    
        $query = $query->paginate(5);
        $items = $query->items();

        $select2Options = [];
        foreach ($items as $item) {
            $text = 'ID #' . $item->id . ' ' . @money($item->amount, 'PHP') . ' ' . '(' . preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($item->source_type)) . ' )';
            
            $select2Options[] = [
                'id' => $item->id,
                'text' => $text,
            ];
        }
    
        return response()->json([
            'results' => $select2Options,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
    
    public function selectPayments(Request $request)
    {
        $query = Payment::query();
    
        $query->select(
            'payments.id',
            'payments.amount',
            'collection_transactions.source_type',
            'collection_transactions.amount as total_amount'
        )
        ->join('collection_transactions', 'payments.collection_transaction_id', '=', 'collection_transactions.id');
    
        if ($request->search) {
            $query->where('payments.id', 'LIKE', '%' . $request->search . '%')
                ->orWhere('collection_transactions.amount', 'LIKE', '%' . $request->search . '%')
                ->orWhere('collection_transactions.source_type', 'LIKE', '%' . $request->search . '%');
        }
    
        $query = $query->paginate(5);
        $items = $query->items();

        $select2Options = [];
        foreach ($items as $item) {
            $text = 'ID #' . $item->id . ' ' . @money($item->total_amount, 'PHP') . ' ' . '(' . preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($item->source_type)) . ' )';
            
            $select2Options[] = [
                'id' => $item->id,
                'text' => $text,
            ];
        }
    
        return response()->json([
            'results' => $select2Options,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
