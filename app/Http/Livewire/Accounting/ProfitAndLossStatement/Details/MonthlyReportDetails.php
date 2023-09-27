<?php

namespace App\Http\Livewire\Accounting\ProfitAndLossStatement\Details;

use App\Enums\CartItemState;
use App\Models\CartItem;
use App\Models\Expense;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use LivewireUI\Modal\ModalComponent;

class MonthlyReportDetails extends ModalComponent
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $month;

    public function mount($month)
    {
        $this->month = $month;
    }

    public static function modalMaxWidth(): string
    {
        return '9xl';
    }

    public function close()
    {
        $this->closeModal();
    }

    public function nextMonth()
    {
        $this->month = Carbon::parse($this->month)->addMonth()->format('F');
    }

    public function previousMonth()
    {
        $this->month = Carbon::parse($this->month)->subMonth()->format('F');
    }

    public function fetchCartItems()
    {
        $query = CartItem::where('state', CartItemState::COMPLETED)
            ->whereMonth('receipt_date', date('m', strtotime($this->month)))
            ->orderByDesc('receipt_date')->paginate(10);

        return $query;
    }

    public function fetchExpenses()
    {
        $query = Expense::whereMonth('expense_at', date('m', strtotime($this->month)))
            ->orderByDesc('expense_at')->paginate(10);

        return $query;
    }

    public function render()
    {
        $cartItems = $this->fetchCartItems();
        $expenses = $this->fetchExpenses();

        return view('livewire.accounting.profit-and-loss-statement.details.monthly-report-details', 
            compact(
                'cartItems',
                'expenses'
            )
        );
    }
}
