<div>
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white">
                        <i class="la la-search text-muted"></i>
                    </span>
                </div>
                <input wire:model.debounce.300ms="search" type="text" class="form-control" placeholder="Search by name, account number...">
            </div>
        </div>
        <div class="col-lg-4">
            <div wire:ignore>
                <select wire:model="selectedStatus" class="form-control searchable-select">
                    <option value="All">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>Account Number</th>
                    <th>Account Owner</th>
                    <th class="text-center">Type</th>
                    <th class="text-right">Current Balance</th>
                    <th class="text-center">Interest Rate</th>
                    <th class="text-center">Opening Date</th>
                    <th class="text-center">Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($savingsAccounts as $account)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-40 symbol-light-primary mr-3">
                                <span class="symbol-label">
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
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-40 symbol-light-success mr-3">
                                <span class="symbol-label">
                                    <i class="flaticon-user text-success"></i>
                                </span>
                            </div>
                            <div>
                                @if($account->customer)
                                    <span class="font-weight-bolder text-dark-75 d-block font-size-lg">
                                        {{ $account->customer->name }}
                                    </span>
                                    <span class="text-muted font-weight-bold">
                                        Customer ID: {{ $account->customer_id }}
                                    </span>
                                @elseif($account->borrower && $account->borrower->customer)
                                    <span class="font-weight-bolder text-dark-75 d-block font-size-lg">
                                        {{ $account->borrower->customer->name }}
                                    </span>
                                    <span class="text-muted font-weight-bold">
                                        Borrower ID: {{ $account->borrower_id }}
                                    </span>
                                @else
                                    <span class="text-muted">Not Assigned</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="font-weight-bolder">{{ $account->accountType->type_name }}</span>
                    </td>
                    <td class="text-right">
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
                    <td class="text-right">
                        <div class="btn-group" role="group">
                            <a href="{{ route('savings-accounts.show', $account->id) }}" class="btn btn-sm btn-clean btn-icon mr-2" title="View Details">
                                <i class="la la-eye text-primary"></i>
                            </a>
                            <a href="{{ route('savings-accounts.statement', $account->id) }}" class="btn btn-sm btn-clean btn-icon" title="View Statement">
                                <i class="la la-file-text text-info"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="flaticon-questions-circular-button icon-6x text-muted"></i>
                            <span class="text-dark-75 font-weight-bold mt-5 font-size-lg">No savings accounts found</span>
                            <a href="/savings-accounts" type="button" class="btn btn-light-primary font-weight-bold mt-3">
                                <i class="flaticon-add icon-md"></i> Create a Savings Account
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($savingsAccounts, 'links') && $savingsAccounts->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $savingsAccounts->links() }}
        </div>
    @endif

    <!-- Create Savings Account Modal -->
    <div wire:ignore.self class="modal fade" id="createSavingsAccountModal" tabindex="-1" role="dialog" aria-labelledby="createSavingsAccountModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSavingsAccountModalLabel">Create New Savings Account</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="savingsAccountForm" wire:submit.prevent="createSavingsAccount">
                        <div class="mb-4">
                            <div class="nav nav-tabs nav-tabs-line">
                                <a class="nav-item nav-link {{ !$useExistingCustomer ? 'active' : '' }}" href="#" wire:click.prevent="toggleExistingCustomer">
                                    <i class="flaticon2-add-1 mr-2"></i>New Customer
                                </a>
                                <a class="nav-item nav-link {{ $useExistingCustomer ? 'active' : '' }}" href="#" wire:click.prevent="toggleExistingCustomer">
                                    <i class="flaticon2-list-3 mr-2"></i>Existing Customer
                                </a>
                            </div>
                        </div>

                        <!-- Customer section - remains the same -->
                        <div class="customer-section mb-5">
                            @if ($useExistingCustomer)
                                <!-- ...existing customer selection UI... -->
                                <div class="form-group">
                                    <label>Search Customer <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('customerId') is-invalid @enderror" 
                                            placeholder="Search by name, company or contact number..." 
                                            wire:model.debounce.300ms="customerSearch">
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-light">
                                                <i class="la la-search"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @error('customerId') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                                    
                                    @if(count($customerSearchResults) > 0)
                                        <div class="position-relative">
                                            <div class="dropdown-menu d-block position-absolute w-100 shadow-sm" style="max-height: 300px; overflow-y: auto;">
                                                @foreach($customerSearchResults as $customer)
                                                    <a href="#" class="dropdown-item" wire:click.prevent="selectCustomer({{ $customer->id }})">
                                                        <strong>{{ $customer->name }}</strong>
                                                        @if($customer->contact_number)
                                                            <span class="text-muted"> - {{ $customer->contact_number }}</span>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- ...New customer form UI... -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('firstName') is-invalid @enderror" 
                                                wire:model.defer="firstName">
                                            @error('firstName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Middle Name</label>
                                            <input type="text" class="form-control @error('middleName') is-invalid @enderror" 
                                                wire:model.defer="middleName">
                                            @error('middleName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('lastName') is-invalid @enderror" 
                                                wire:model.defer="lastName">
                                            @error('lastName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date of Birth <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('dateOfBirth') is-invalid @enderror" 
                                                wire:model.defer="dateOfBirth">
                                            @error('dateOfBirth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Contact Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('contactNumber') is-invalid @enderror" 
                                                wire:model.defer="contactNumber">
                                            @error('contactNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Street Address <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('streetAddress') is-invalid @enderror" 
                                                wire:model.defer="streetAddress">
                                            @error('streetAddress') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                wire:model.defer="email">
                                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Account Information Section -->
                        <h5 class="font-weight-bold mb-4">Account Information</h5>
                        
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
                        <i class="flaticon-add icon-md"></i> Create Account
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
        Livewire.on('openSavingsAccountModal', function() {
            $('#createSavingsAccountModal').modal('show');
        });
        
        Livewire.on('closeModal', function() {
            $('#createSavingsAccountModal').modal('hide');
            
            // Clean up modal backdrop when closed
            $('#createSavingsAccountModal').on('hidden.bs.modal', function () {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                $('body').css('padding-right', '');
            });
        });
    });
    
    // When Bootstrap has hidden the modal, reset the Livewire state
    $('#createSavingsAccountModal').on('hidden.bs.modal', function () {
        Livewire.emit('resetForm');
    });
</script>
@endpush
