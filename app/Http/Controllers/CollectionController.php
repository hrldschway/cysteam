<?php

namespace App\Http\Controllers;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Exports\Collection\CollectionTransactionsExport;
use App\Exports\CollectionOverviewExport;
use App\Exports\StatementOfAccountExport;
use App\Models\Borrower;
use App\Models\Collection;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Traits\AccountReceivableTrait;

class CollectionController extends Controller
{
    use AccountReceivableTrait;

    public function index(Request $request)
    {
        $overallAccountReceivables = $this->accountReceivablesOverview(null, null);
        $getAgingAccountReceivablesSummary = $this->getAgingAccountReceivablesSummary();
        $from = $request->from;
        $to = $request->to;

        return view('collection.index', compact('overallAccountReceivables', 'getAgingAccountReceivablesSummary', 'from', 'to'));
    }

    public function receivablesVsCollectionsChart($year)
    {
        $getMonthlySalesOfTheYearReceivables = $this->getMonthlySalesOfTheYear('due_date_at', 'add', $year)->pluck('total_amount');
        $getMonthlySalesOfTheYearCollections = $this->getMonthlySalesOfTheYear('created_at', 'payment', $year)->pluck('total_amount');
        $invoiceTransactions = $this->getMonthlyTransactionOfTheYear('due_date_at', 'add', $year)->pluck('total_transactions');
        $paymentTransactions = $this->getMonthlyTransactionOfTheYear('created_at', 'payment', $year)->pluck('total_transactions');

        return [
            "receivables" => $getMonthlySalesOfTheYearReceivables,
            "collections" => $getMonthlySalesOfTheYearCollections,
            "invoiceTransactions" => $invoiceTransactions,
            "paymentTransactions" => $paymentTransactions
        ];
    }

    public function transactions(Customer $customer, Request $request)
    {
        if (!$collection = $customer->collection) {
            $collection = new Collection([
                'customer_id' => $customer->id,
                'balance' => 0,
                'last_payment' => 0,
            ]);
            $collection->save();
        }

        return view('collection.transactions', compact('collection'));
    }

    public function histories(Collection $collection, CollectionTransaction $collectionTransaction, Request $request)
    {
        $histories = CollectionTransaction::select(
            'collection_transactions.id',
            'collection_transactions.collection_id',
            'collection_transactions.borrower_id',
            'collection_transactions.loan_id',
            'collection_transactions.source_id',
            'collection_transactions.source_type',
            'collection_transactions.due_date_at',
            'collection_transactions.type',
            'collection_transactions.remarks',
            'collection_transactions.reference_id',
            'collection_transactions.balance',
            'collection_transactions.extra_parameter',
            'collection_transactions.transaction_code',
            'collection_transactions.created_at',
            'collection_transactions.updated_at',
            'payments.payment_type',
            'payments.bank',
            'payments.check_number',
            'payments.user_id',
            'users.name as user'
        )
            ->selectRaw("IF(collection_transactions.type = 'payment', CONCAT('-', collection_transactions.amount), collection_transactions.amount) as amount")
            ->selectRaw("DATE_FORMAT(IF(collection_transactions.type = 'payment', payments.date, DATE(collection_transactions.created_at)), '%M %d, %Y') AS payment_date")
            ->selectRaw("IF(collection_transactions.type = 'payment', true, false) AS is_payment")
            ->leftJoin('payments', function ($leftJoin) {
                $leftJoin->on('payments.id', 'collection_transactions.source_id')
                    ->where('collection_transactions.source_type', Payment::class)
                    ->leftJoin('users', 'users.id', 'payments.user_id');
            })
            ->where('collection_transactions.reference_id', $collectionTransaction->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->orderByDesc('collection_transactions.source_id')
            ->orderByDesc('collection_transactions.created_at')
            ->paginate();

        $totalAmountPaid = (float) CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_paid')
            ->where('collection_transactions.reference_id', $collectionTransaction->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->pluck('total_paid')->first();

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
                ->forStartingDate($request->startingDate)->forEndingDate($request->endingDate)
                ->forOrderBy($request->orderBy)->forDisplayFullyPaid($request->displayFullyPaid),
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

    public function viewAgingReceivableAccounts()
    {
        return view('collection.aging_receivable_accounts');
    }

    public function loans(Request $request, Customer $customer)
    {
        $loans = Loan::where('state', '!=', LoanState::CANCELLED)
            ->where(
                'borrower_id',
                Borrower::select('id')
                    ->where('customer_id', $customer->id)
                    ->pluck('id')
                    ->first()
        );

        $loans->select('id')
            ->selectRaw('loan_number as text');

        if ($request->search) {
            $loans->where('loan_number', 'LIKE', '%' . $request->search . '%');
        }

        $loans = $loans->paginate(5);

        $items = $loans->items();
        if ($request->page == 1) {
            $items = collect($loans->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $loans->hasMorePages()
        ]);
    }

    public function getCollectionGroups(Request $request, Customer $customer)
    {
        $query = CollectionGroup::where('customer_id', $customer->id);

        $query->select('id')
        ->selectRaw('name as text');

        if ($request->search) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $query = $query->paginate(5);

        $items = $query->items();
        if ($request->page == 1) {
            $items = collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages()
        ]);
    }

    public function customerGroups()
    {
        return view('collection.customer_groups');
    }

    public function customerGroupDetails(CustomerGroup $customerGroup)
    {
        return view('collection.customer_group_details', 
            compact('customerGroup'));
    }

    public function transactionDetails(Customer $customer, CollectionTransaction $collectionTransaction)
    {
        $collection = $customer->collection;

        return view('collection.transaction_details', compact('collection', 'collectionTransaction'));
    }
}
