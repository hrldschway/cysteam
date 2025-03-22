<div class="col-md-12">
    
            <div class="card card-custom gutter-b">
                <div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label font-weight-bolder text-dark">
                            Savings Accounts
                        </span>
                    </h3>
                    <div class="d-flex align-items-center">
                        <div class="input-group mr-3" style="width: 250px;">
                            <input type="text" class="form-control" placeholder="Search accounts" wire:model.debounce.300ms="search">
                            <div class="input-group-append">
                                <span class="input-group-text bg-light">
                                    <i class="la la-search"></i>
                                </span>
                            </div>
                        </div>

                        <div wire:ignore class="mr-3">
                            <select wire:model="selectedStatus" class="form-control searchable-select" style="width: 150px">
                                <option value="All">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>

                        <button type="button" class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#createSavingsAccountModal">
                            <i class="flaticon-add"></i> New Account
                        </button>
                    </div>
                </div>

                <div class="card-body pt-2">
                    @if ($savingsAccounts->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-borderless table-vertical-center">
                                <thead>
                                    <tr>
                                        <th class="p-0 min-w-150px">Account Number</th>
                                        <th class="p-0 min-w-100px text-center">Type</th>
                                        <th class="p-0 min-w-100px text-center">Current Balance</th>
                                        <th class="p-0 min-w-100px text-center">Interest Rate</th>
                                        <th class="p-0 min-w-100px text-center">Opening Date</th>
                                        <th class="p-0 min-w-80px text-center">Status</th>
                                        <th class="p-0 min-w-150px text-right pr-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($savingsAccounts as $account)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-40 symbol-light-primary mr-3">
                                                    <span class="symbol-label rounded-circle">
                                                        <i class="flaticon-piggy-bank text-primary"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="font-weight-bolder text-dark-75 d-block font-size-lg">
                                                        {{ $account->account_number }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        Created: {{ $account->created_at->format('M d, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="font-weight-bolder">{{ $account->accountType->type_name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="font-weight-bolder text-dark-75">@money($account->current_balance, 'PHP')</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="font-weight-bolder text-dark-75">{{ $account->accountType->interest_rate }}%</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="font-weight-bolder">{{ \Carbon\Carbon::parse($account->opening_date)->format('M d, Y') }}</span>
                                        </td>
                                        <td class="text-center">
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
                                        </td>
                                        <td class="text-right pr-3">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('savings-accounts.show', $account->id) }}" class="btn btn-sm btn-clean btn-icon" title="View Details">
                                                    <i class="la la-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-clean btn-icon" title="Make Deposit" 
                                                    wire:click="$emit('openDepositModal', {{ $account->id }})">
                                                    <i class="la la-plus-circle text-success"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-clean btn-icon" title="Make Withdrawal" 
                                                    wire:click="$emit('openWithdrawalModal', {{ $account->id }})">
                                                    <i class="la la-minus-circle text-danger"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-clean btn-icon" title="View Statement" 
                                                    onclick="window.open('{{ route('savings-accounts.statement', $account->id) }}', '_blank')">
                                                    <i class="la la-file-text"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-5">
                            {{ $savingsAccounts->links() }}
                        </div>
                    @else
                        <div class="text-center py-10">
                            <div class="d-flex flex-column align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M20 19H4C2.9 19 2 18.1 2 17H22C22 18.1 21.1 19 20 19Z" fill="currentColor"/>
                                        <path d="M20 5H4C3.4 5 3 5.4 3 6V17H21V6C21 5.4 20.6 5 20 5Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <div class="text-dark-75 font-weight-bold mt-5 font-size-lg">No savings accounts found</div>
                                <button type="button" class="btn btn-light-primary font-weight-bold mt-3" wire:click="openModal" data-toggle="modal" data-target="#createSavingsAccountModal">
                                    <i class="flaticon-add"></i> Create a Savings Account
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        
    
    <!-- Create Savings Account Modal -->
    <div wire:ignore.self class="modal fade" id="createSavingsAccountModal" tabindex="-1" role="dialog" aria-labelledby="createSavingsAccountModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSavingsAccountModalLabel">Create New Savings Account</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="savingsAccountForm" wire:submit.prevent="createSavingsAccount">
                        <div class="form-group">
                            <label>Account Type <span class="text-danger">*</span></label>
                            <select class="form-control @error('typeId') is-invalid @enderror" wire:model.defer="typeId">
                                <option value="">Select Account Type</option>
                                @foreach($accountTypes as $type)
                                <option value="{{ $type->id }}">
                                    {{ $type->type_name }} ({{ $type->interest_rate }}% interest, 
                                    Min. Balance: @money($type->minimum_balance ?? 0, 'PHP'))
                                </option>
                                @endforeach
                            </select>
                            @error('typeId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label>Account Number (Optional)</label>
                            <input type="text" class="form-control @error('accountNumber') is-invalid @enderror" 
                                wire:model.defer="accountNumber" placeholder="Will be auto-generated if left blank">
                            @error('accountNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label>Initial Deposit <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" step="0.01" min="0" class="form-control @error('initialBalance') is-invalid @enderror" 
                                    wire:model.defer="initialBalance">
                            </div>
                            @error('initialBalance') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" form="savingsAccountForm" class="btn btn-primary font-weight-bold">
                        <i class="flaticon-add"></i> Create Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize select fields
        $('.searchable-select').select2();
        
        // Update Livewire when select2 changes
        $('.searchable-select').on('change', function (e) {
            @this.set('selectedStatus', $(this).val());
        });
    });
    
    // For the Livewire version of opening the modal
    window.addEventListener('livewire:load', function () {
        Livewire.on('openModal', function() {
            $('#createSavingsAccountModal').modal('show');
        });
        
        Livewire.on('closeModal', function() {
            $('#createSavingsAccountModal').modal('hide');
        });
    });
    
    // When Bootstrap has hidden the modal, reset the Livewire state
    $('#createSavingsAccountModal').on('hidden.bs.modal', function () {
        Livewire.emit('resetForm');
        @this.closeModal();
    });
</script>
@endpush
