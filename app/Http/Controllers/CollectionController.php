<?php

namespace App\Http\Controllers;

use App\Enums\CollectionTransactionType;
use App\Exports\Collection\CollectionTransactionsExport;
use App\Exports\CollectionOverviewExport;
use App\Exports\StatementOfAccountExport;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $totalCustomers = Customer::whereHas('collections')->count();

        $totalReceivables = Collection::sum('balance');

        $collections = Collection::all();

        return view('collection.index', compact('totalCustomers', 'totalReceivables'));
    }

    public function transactions(Customer $customer, Request $request)
    {
        $collection = $customer->collection;

        return view('collection.transactions', compact('collection'));
    }

    public function histories(Collection $collection, CollectionTransaction $collectionTransaction, Request $request)
    {
        $histories = CollectionTransaction::select('*')
            ->selectRaw("IF(type = 'payment', true, false) AS is_payment")
            ->where('reference_id', $collectionTransaction->id)
            ->where('source_type', Payment::class)->get();

        $totalPaid = CollectionTransaction::selectRaw('SUM(amount) as total_paid')
            ->where('reference_id', $collectionTransaction->id)
            ->where('source_type', Payment::class)
            ->where('type', CollectionTransactionType::PAYMENT)
            ->pluck('total_paid')->first();

        $totalCancelled = CollectionTransaction::selectRaw('SUM(amount) as total_paid')
            ->where('reference_id', $collectionTransaction->id)
            ->where('source_type', Payment::class)
            ->where('type', CollectionTransactionType::CANCEL)
            ->pluck('total_paid')->first();

        $totalAmountPaid = (float) $totalPaid - (float) $totalCancelled;

        return view('collection.histories', compact('collection', 'collectionTransaction', 'histories', 'totalAmountPaid'));
    }

    public function collectionTransactions(Request $request)
    {
        return view('collection.statement_of_accounts');
    }

    public function statementOfAccounts()
    {
        return view('collection.statement_of_accounts');
    }

    public function exportCollectionTransactions(Request $request)
    {
        return Excel::download((new CollectionTransactionsExport)->forCustomer($request->customer)
                ->forSalesperson($request->salesperson)->forPaymentStatus($request->paymentStatus)
                ->forReceiptNo($request->receiptNo)->forDueDateFilter($request->dueDateFilter)
                ->forStartingDate($request->startingDate)->forEndingDate($request->endingDate),
            Carbon::today()->format('Y-m-d') . '-collection-transactions.xlsx'
        );
    }

    public function exportStatementOfAccount(Request $request)
    {
        return new StatementOfAccountExport($request);
    }

    public function collectionGroups(Customer $customer)
    {
        return view('collection.groups', compact('customer'));
    }

    public function exportCollection()
    {
        return new CollectionOverviewExport();
    }

    public function renderCollectionGroups(Request $request)
    {
        $customer = Customer::find($request->customerId);

        $collectionGroups = $customer->collectionGroups();

        $collectionGroups->select('id', 'name as text');

        if ($request->search) {
            $collectionGroups->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $collectionGroups = $collectionGroups->paginate(5);

        return response()->json([
            'results' => $collectionGroups->items(),
            'hasMorePages' => $collectionGroups->hasMorePages()
        ]);
    }


    public function customers(Request $request)
    {
        $customerIds = Collection::select('customer_id')->pluck('customer_id');
        $customers = Customer::select('id')
            ->selectRaw(
                "CONCAT(IFNULL(company, ''),
                IF(personnel_name IS NULL, '',
                CONCAT(' (', personnel_name , ')')))
                as text"
            )->whereIn('id', $customerIds);

        if ($request->search) {
            $customers->where('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('personnel_name', '%' . $request->search . '%');
        }
        $customers = $customers->paginate(5);

        $items = $customers->items();
        if ($request->page == 1) {
            $items = collect($customers->items())->prepend(['id' => 'all', 'text' => 'All', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }
}
