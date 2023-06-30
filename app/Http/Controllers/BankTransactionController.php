<?php

namespace App\Http\Controllers;

use App\Models\CollectionTransaction;
use App\Models\PayableTransaction;
use Illuminate\Http\Request;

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
            ->where('amount', 'LIKE', '%' . $search . '%')
            ->select('id', 'amount')
            ->orderBy('amount')
            ->paginate($perPage, ['*'], 'page', $page);
    
        $payableTransactions = PayableTransaction::query()
            ->where('amount', 'LIKE', '%' . $search . '%')
            ->select('id', 'amount')
            ->orderBy('amount')
            ->paginate($perPage, ['*'], 'page', $page);
    
        $partners = [];
    
        foreach ($collectionTransactions as $collectionTransaction) {
            $partners[] = [
                'id' => $collectionTransaction->id,
                'text' => '₱' . number_format($collectionTransaction->amount, 2),
                'type' => 'Account Receivables',
            ];
        }
    
        foreach ($payableTransactions as $payableTransaction) {
            $partners[] = [
                'id' => $payableTransaction->id,
                'text' => '₱' . number_format($payableTransaction->amount, 2),
                'type' => 'Payable Transactions',
            ];
        }
    
        $groupedPartners = collect($partners)->groupBy('type');
    
        $options = [];
    
        foreach ($groupedPartners as $type => $group) {
            $optgroup = [
                'text' => ucfirst($type),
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
    
        $hasMorePages = $collectionTransactions->hasMorePages() || $payableTransactions->hasMorePages();
    
        return response()->json(['results' => $options, 'hasMorePages' => $hasMorePages]);
    }
}
