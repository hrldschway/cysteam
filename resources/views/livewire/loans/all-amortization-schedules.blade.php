<div>
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">All Amortization Schedules</h3>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <input wire:model.debounce.500ms="search" type="text" class="form-control" placeholder="Search by loan number, borrower, or amount">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Filters</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <h6 class="dropdown-header">Status</h6>
                                <a class="dropdown-item {{ $filters['status'] === '' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', '')">All</a>
                                <a class="dropdown-item {{ $filters['status'] === 'paid' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', 'paid')">Paid</a>
                                <a class="dropdown-item {{ $filters['status'] === 'unpaid' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', 'unpaid')">Unpaid</a>
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">Loan Number</h6>
                                <div class="px-3 py-2">
                                    <input wire:model.debounce.500ms="filters.loan_number" type="text" class="form-control" placeholder="Loan Number">
                                </div>
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">Borrower</h6>
                                <div class="px-3 py-2">
                                    <input wire:model.debounce.500ms="filters.borrower" type="text" class="form-control" placeholder="Borrower Name/No.">
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" wire:click.prevent="resetFilters">Reset Filters</a>
                            </div>
                        </div>
                        <div class="input-group-append ml-2">
                            <a href="{{ route('loans.makeRepayment') }}" class="btn btn-success">
                                <i class="fas fa-money-bill-wave mr-1"></i> Bulk Repayment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div wire:loading wire:target="search, resetFilters, sortBy" class="alert mb-3">
                <i class="fas fa-spinner fa-spin mr-2"></i> Loading data...
            </div>
            
            @if(!empty($filters['loan_number']) && $amortizationTransactions->count() > 0)
                <div class="alert alert-info mb-4">
                    <div class="row">
                        <div class="col-12">
                            <h5>Summary for Loan #{{ $filters['loan_number'] }}</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3">
                            <div class="small text-muted">Total Principal Balance</div>
                            <div class="h5">₱{{ number_format($amortizationTransactions->sum('principal_balance'), 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Total Interest Balance</div>
                            <div class="h5">₱{{ number_format($amortizationTransactions->sum('interest_balance'), 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Total VAT Balance</div>
                            <div class="h5">₱{{ number_format($amortizationTransactions->sum('vat_balance'), 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Total Overall Balance</div>
                            <div class="h5 font-weight-bold">₱{{ number_format($amortizationTransactions->sum('balance'), 2) }}</div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th wire:click="sortBy('due_date_at')" class="cursor-pointer">
                                Due Date
                                @if($sortField === 'due_date_at')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Loan Number</th>
                            <th>Borrower</th>
                            <th wire:click="sortBy('principal_balance')" class="cursor-pointer">
                                Principal Balance
                                @if($sortField === 'principal_balance')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('interest_balance')" class="cursor-pointer">
                                Interest Balance
                                @if($sortField === 'interest_balance')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('vat_balance')" class="cursor-pointer">
                                VAT Balance
                                @if($sortField === 'vat_balance')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('balance')" class="cursor-pointer">
                                Total Balance
                                @if($sortField === 'balance')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($amortizationTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->due_date_at ? date('M d, Y', strtotime($transaction->due_date_at)) : 'N/A' }}</td>
                                <td>
									<a href="{{ route('loans.show', $transaction->loan_id) }}">
										{{ $transaction->loan->loan_number }}
									</a>
								</td>
                                <td>
									<a href="{{ route('borrowers.show', $transaction->loan->borrower->id) }}">
									{{ $transaction->loan->borrower->name }} ({{ $transaction->loan->borrower->borrower_no }})
									</a>
								</td>
                                <td>₱{{ number_format($transaction->principal_balance, 2) }}</td>
                                <td>₱{{ number_format($transaction->interest_balance, 2) }}</td>
                                <td>₱{{ number_format($transaction->vat_balance, 2) }}</td>
                                <td>₱{{ number_format($transaction->balance, 2) }}</td>
                                <td>
                                    @if($transaction->balance > 0)
                                        <span class="badge badge-light text-danger">Unpaid</span>
                                    @else
                                        <span class="badge badge-light text-success">Paid</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->balance > 0)
                                        <a href="{{ route('payments.repayment', [$transaction->collection_id, $transaction->id]) }}" class="btn btn-success btn-sm">
                                            Make Repayment
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No amortization schedules found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $amortizationTransactions->links() }}
            <div class="small text-muted mt-2">
                Showing {{ $amortizationTransactions->firstItem() ?? 0 }} to {{ $amortizationTransactions->lastItem() ?? 0 }} of {{ $amortizationTransactions->total() }} entries
            </div>
        </div>
    </div>
</div>
