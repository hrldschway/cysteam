<?php

namespace App\Http\Livewire\Loans\PendingCharges;

use App\Models\LoanPenalty;
use Livewire\Component;

class DotNotification extends Component
{
    public function render()
    {
        $pendingChargesCount = LoanPenalty::where('is_submitted', false)
            ->count();

        return view('livewire.loans.pending-charges.dot-notification', 
            compact('pendingChargesCount'));
    }
}
