<div>
    <ul class="nav nav-tabs nav-tabs-line nav-bold">
        <li class="nav-item">
            <a wire:click="changeTab('savings-accounts')" 
                class="nav-link @if ($tab == 'savings-accounts') active @endif pt-0" data-toggle="tab" 
                href="#kt_tab_pane_1">
                Savings Accounts
            </a>
        </li>
        <li class="nav-item">
            <a wire:click="changeTab('savings-accounts-summary')" 
                class="nav-link @if ($tab == 'savings-accounts-summary') active @endif pt-0" data-toggle="tab" 
                href="#kt_tab_pane_2">
                Savings Accounts Summary
            </a>
        </li>
    </ul>
    <div class="card-body">
        @switch($tab)
            @case('savings-accounts')
                @livewire('savings-accounts.savings-account-index', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-savings'))
                @break
            @case('savings-accounts-summary')
                @livewire('savings-accounts.savings-account-summary', ['customerId' => $borrower->customer->id])
                @break
        @endswitch
    </div>
</div>
