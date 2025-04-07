<div>
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">
                    <span class="d-block text-dark font-weight-bolder">Savings Account: {{ $account->account_number }}</span>
                    <span class="d-block text-muted mt-2 font-size-sm">Account details and transaction history</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ url()->previous() }}" class="btn btn-light-primary font-weight-bold mr-2">
                    <i class="la la-arrow-left"></i> Back
                </a>
                <div class="dropdown dropdown-inline">
                    <button type="button" class="btn btn-primary font-weight-bold dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('savings-accounts.statement', $account->id) }}">
                            <i class="la la-file-text"></i> View Statement
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-success" href="#" wire:click="$emit('openDepositModal', {{ $account->id }})">
                            <i class="la la-plus-circle"></i> Make Deposit
                        </a>
                        <a class="dropdown-item text-danger" href="#" wire:click="$emit('openWithdrawalModal', {{ $account->id }})">
                            <i class="la la-minus-circle"></i> Make Withdrawal
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Account Information -->
            <div class="row mb-8">
                <div class="col-lg-8 mb-4">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Account Type:</span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="font-weight-bolder text-dark">{{ $account->accountType->type_name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Interest Rate:</span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="font-weight-bolder text-dark">{{ $account->accountType->interest_rate }}%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Opening Date:</span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="font-weight-bolder text-dark">{{ \Carbon\Carbon::parse($account->opening_date)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Min. Balance:</span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="font-weight-bolder text-dark">@money($account->accountType->minimum_balance ?? 0, 'PHP')</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Status:</span>
                                </div>
                                <div class="flex-grow-1">
                                    @switch($account->status)
                                        @case('active')
                                            <span class="label label-lg label-light-success label-inline">Active</span>
                                            @break
                                        @case('inactive')
                                            <span class="label label-lg label-light-warning label-inline">Inactive</span>
                                            @break
                                        @case('closed')
                                            <span class="label label-lg label-light-danger label-inline">Closed</span>
                                            @break
                                        @default
                                            <span class="label label-lg label-light-info label-inline">{{ $account->status }}</span>
                                    @endswitch
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex mb-5">
                                <div class="mr-5 flex-shrink-0">
                                    <span class="font-weight-bold text-dark-50">Account Holder:</span>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="font-weight-bolder text-dark">{{ $account->borrower->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-custom bg-light-success">
                        <div class="card-body">
                            <div class="text-center">
                                <span class="text-dark-75 font-size-h6">Current Balance</span>
                                <div wire:loading.class="opacity-50">
                                    <div class="text-success font-weight-boldest font-size-h1 mt-2">
                                        @money($account->current_balance ?? 0, 'PHP')
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-sm btn-success mr-2" wire:click="$emit('openDepositModal', {{ $account->id }})">
                                        <i class="la la-plus-circle"></i> Deposit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" wire:click="$emit('openWithdrawalModal', {{ $account->id }})">
                                        <i class="la la-minus-circle"></i> Withdraw
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Transactions -->
            <div class="mt-10">
                <div class="d-flex justify-content-between align-items-center mb-6">
                    <h4 class="font-weight-bold">Recent Transactions</h4>
                    <a href="{{ route('savings-accounts.statement', $account->id) }}" class="btn btn-light-primary btn-sm font-weight-bold">
                        <i class="la la-file-text"></i> Full Statement
                    </a>
                </div>
                
                <div wire:loading.block>
                    <div class="d-flex justify-content-center py-5">
                        <div class="spinner spinner-primary spinner-lg"></div>
                    </div>
                </div>
                
                <div wire:loading.remove>
                    @if($recentTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Reference</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Balance</th>
                                        <th>Performed By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('M d, Y h:i A') }}</td>
                                            <td>
                                                @switch($transaction->transaction_type)
                                                    @case('deposit')
                                                        <span class="label label-lg label-light-success label-inline">Deposit</span>
                                                        @break
                                                    @case('withdrawal')
                                                        <span class="label label-lg label-light-danger label-inline">Withdrawal</span>
                                                        @break
                                                    @case('interest')
                                                        <span class="label label-lg label-light-info label-inline">Interest</span>
                                                        @break
                                                    @default
                                                        <span class="label label-lg label-light-primary label-inline">{{ ucfirst($transaction->transaction_type) }}</span>
                                                @endswitch
                                            </td>
                                            <td>{{ $transaction->reference_number }}</td>
                                            <td>{{ $transaction->description ?: '-' }}</td>
                                            <td class="font-weight-bold">
                                                @if($transaction->transaction_type == 'deposit' || $transaction->transaction_type == 'interest')
                                                    <span class="text-success">+@money($transaction->amount ?? 0, 'PHP')</span>
                                                @else
                                                    <span class="text-danger">-@money($transaction->amount ?? 0, 'PHP')</span>
                                                @endif
                                            </td>
                                            <td class="font-weight-bold">@money($transaction->new_balance ?? 0, 'PHP')</td>
                                            <td>{{ $transaction->user->name ?? 'System' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-custom alert-light-info fade show" role="alert">
                            <div class="alert-icon"><i class="flaticon-info"></i></div>
                            <div class="alert-text">No transactions found for this account.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
