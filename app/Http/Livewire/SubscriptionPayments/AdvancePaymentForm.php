<?php

namespace App\Http\Livewire\SubscriptionPayments;

use App\Enums\ClientPaymentStatus;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AdvancePaymentForm extends ModalComponent
{
    use LivewireAlert;

    public $startMonth;
    public $endMonth;
    public $proofOfPayment;
    public $availableMonths = [];

    protected function rules()
    {
        return [
            'startMonth' => ['bail', 'required', 'date_format:Y-n'],
            'endMonth' => ['bail', 'required', 'date_format:Y-n', 'after_or_equal:startMonth'],
            'proofOfPayment' => ['bail', 'required']
        ];
    }

    public function mount()
    {
        $this->availableMonths = $this->getFutureMonths();
    }

    public function getFutureMonths()
    {
        $months = [];
        $currentYear = date('Y');
        $currentMonth = date('n');
        $existingPayments = SubscriptionPayment::whereYear('due_date', date('Y'))
            ->selectRaw('MONTH(due_date) as month')
            ->pluck('month')
            ->toArray();

        for ($month = $currentMonth + 1; $month <= 12; $month++) {
            if (in_array($month, $existingPayments)) {
                continue;
            }
            
            $months[] = [
                'value' => "$currentYear-$month",
                'label' => date("F", mktime(0, 0, 0, $month, 1)) . " $currentYear"
            ];
        }

        return $months;
    }

    public function save()
    {
        $this->validate();

        [$startYear, $startMonth] = explode('-', $this->startMonth);
        [$endYear, $endMonth] = explode('-', $this->endMonth);

        for ($year = $startYear; $year <= $endYear; $year++) {
            for ($month = ($year == $startYear ? $startMonth : 1); $month <= ($year == $endYear ? $endMonth : 12); $month++) {
                SubscriptionPayment::create([
                    'user_id' => auth()->user()->id,
                    'due_date' => "$year-$month-01",
                    'proof_of_payment' => $this->proofOfPayment,
                    'payment_date' => "$year-$month-01",
                    'payment_status' => ClientPaymentStatus::APPROVED
                ]);
            }
        }

        $this->closeModal();
        $this->emitTo('subscription-payments.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The advance payment was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.subscription-payments.advance-payment-form');
    }
}
