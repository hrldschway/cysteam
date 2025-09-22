<?php

namespace App\Http\Controllers;

use App\Enums\CollectionTransactionType;
use App\Exports\CollectionExport;
use App\Models\CancelTransaction;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Collection;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\LoanPenalty;
use App\Traits\CollectionTrait;
use Illuminate\Http\Request;

class CollectionTransactionController extends Controller
{
  use CollectionTrait;

    public function payments(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        return view('collection.payment', compact('collection', 'collectionTransaction'));
    }

    /**
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export(Collection $collection, $type = 'All', $selectedCollectionGroup, Request $request) 
    {
      return new CollectionExport($collection, $type, $selectedCollectionGroup, $request);
    }

    public function cancel(Customer $customer, CollectionTransaction $collectionTransaction)
    {
      if ($collectionTransaction->balance > 0) {

        switch ($collectionTransaction->source_type) {
          case Cart::class:
              $cart = Cart::find($collectionTransaction->source_id);
              $remarks = 'Cart: ' . $cart->reference_number;
            break;
          case Debt::class:
              $debt = Debt::find($collectionTransaction->source_id);
              $remarks = $debt->receipt_number ? 'Debt: ' . $debt->receipt_number : 'Canceled debt';
            break;
          case LoanPenalty::class:
              $loanPenalty = LoanPenalty::find($collectionTransaction->source_id);
              $remarks = 'Deleted Loan Penalty ID #' . $loanPenalty->id;
              $loanPenalty->delete();
            break;
        }

        $cancelTransaction = new CancelTransaction();
        $cancelTransaction->user_id = auth()->user()->id;
        $cancelTransaction->source_id = $collectionTransaction->id;
        $cancelTransaction->source_type = get_class($collectionTransaction);
        $cancelTransaction->save();

        $amount = $collectionTransaction->balance ? $collectionTransaction->balance : $collectionTransaction->amount;
        $collection = $collectionTransaction->collection;
        $collection->balance -= $collectionTransaction->balance;
        $collection->save();

        $this->collectionTransaction($cancelTransaction, $customer, CollectionTransactionType::CANCEL(), $amount, null, $remarks);

        return redirect()->route('collections.transactions', $customer->id)->withStatus('Transaction was canceled!');
      } else {
        return redirect()->route('collections.transactions', $customer->id)->withStatus('Transaction was not canceled!');
      }
    }

    public function paymentDetails(Collection $collection, CollectionTransaction $collectionTransaction)
    {
      return view('collection.payment_details', compact('collection', 'collectionTransaction'));
    }

    public function getCancelledTransactions()
    {
        return view('collection.cancelled_transactions');
    }

    public function getCancelledTransactionDetails($id)
    {
        return view('collection.cancelled_transaction_details', compact('id'));
    }
}

