<div>
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white">
                        <i class="la la-search text-muted"></i>
                    </span>
                </div>
                <input wire:model.debounce.300ms="search" type="text" class="form-control" placeholder="Search account types...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Account Type Name</th>
                    <th class="text-center">Interest Rate (%)</th>
                    <th class="text-right">Minimum Balance</th>
                    <th class="text-center">Active Accounts</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($savingsAccountTypes as $type)
                <tr>
                    <td>{{ $type->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-40 symbol-light-primary mr-3">
                                <span class="symbol-label">
                                    <i class="flaticon-piggy-bank text-primary"></i>
                                </span>
                            </div>
                            <div>
                                <span class="font-weight-bolder text-dark-75 d-block font-size-lg">{{ $type->type_name }}</span>
                                @if($type->other_features)
                                    <span class="text-muted font-weight-bold">{{ Str::limit($type->other_features, 50) }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center font-weight-bold">{{ number_format($type->interest_rate, 2) }}%</td>
                    <td class="text-right">@money($type->minimum_balance, 'PHP')</td>
                    <td class="text-center">{{ $type->accounts_count ?? 0 }}</td>
                    <td class="text-right">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-clean btn-icon mr-2" 
                                wire:click="edit({{ $type->id }})" 
                                data-toggle="tooltip" title="Edit">
                                <i class="la la-edit text-primary"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-clean btn-icon"
                                @if(isset($type->accounts_count) && $type->accounts_count > 0)
                                    disabled
                                    data-toggle="tooltip" title="Cannot delete (in use)"
                                @else
                                    wire:click="confirmDelete({{ $type->id }})"
                                    data-toggle="tooltip" title="Delete"
                                @endif>
                                <i class="la la-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="flaticon-questions-circular-button icon-6x text-muted"></i>
                            <span class="text-dark-75 font-weight-bold mt-5 font-size-lg">No account types found</span>
                            <button type="button" class="btn btn-light-primary font-weight-bold mt-3" wire:click="openModal">
                                Create your first account type
                            </button>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($savingsAccountTypes, 'links') && $savingsAccountTypes->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $savingsAccountTypes->links() }}
        </div>
    @endif

    <!-- Modal for Create/Edit -->
    @if($isOpen)
    <div class="modal show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);" id="accountTypeModal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $isEdit ? 'Edit' : 'Create' }} Savings Account Type</h5>
                    <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="form-group">
                            <label for="type_name" class="font-weight-bold required">Account Type Name</label>
                            <input type="text" class="form-control @error('type_name') is-invalid @enderror" 
                                id="type_name" wire:model.defer="type_name"
                                placeholder="e.g. Regular Savings, Premium Savings">
                            @error('type_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="interest_rate" class="font-weight-bold required">Interest Rate (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" class="form-control @error('interest_rate') is-invalid @enderror" 
                                    id="interest_rate" wire:model.defer="interest_rate">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <span class="form-text text-muted">Annual interest rate for this account type.</span>
                            @error('interest_rate') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="minimum_balance" class="font-weight-bold">Minimum Balance</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" step="0.01" min="0" class="form-control @error('minimum_balance') is-invalid @enderror" 
                                    id="minimum_balance" wire:model.defer="minimum_balance">
                            </div>
                            <span class="form-text text-muted">Minimum balance required to maintain this account type.</span>
                            @error('minimum_balance') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="other_features" class="font-weight-bold">Other Features</label>
                            <textarea class="form-control @error('other_features') is-invalid @enderror" 
                                id="other_features" wire:model.defer="other_features" rows="3"
                                placeholder="Additional features or requirements"></textarea>
                            <span class="form-text text-muted">List any additional features or benefits of this account type.</span>
                            @error('other_features') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="la {{ $isEdit ? 'la-save' : 'la-plus' }}"></i>
                                {{ $isEdit ? 'Update' : 'Create' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Delete Confirmation Modal - Add this for delete confirmation -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this account type? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete({{ $deleteId }})">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
    
    document.addEventListener('livewire:load', function() {
        // Add event listener for Escape key to close modal
        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && @this.isOpen) {
                @this.closeModal();
            }
        });
        
        // Prevent scrolling when modal is open
        Livewire.hook('message.processed', function() {
            if (@this.isOpen) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        });
        
        // Show delete confirmation modal
        window.addEventListener('show-delete-confirmation', event => {
            $('#deleteConfirmationModal').modal('show');
        });
        
        // Hide delete confirmation modal after delete and clean up backdrop
        Livewire.on('accountTypeDeleted', function() {
            // Hide the modal
            $('#deleteConfirmationModal').modal('hide');
            
            // Clean up the backdrop properly after modal is hidden
            $('#deleteConfirmationModal').on('hidden.bs.modal', function () {
                // Remove the backdrop
                $('.modal-backdrop').remove();
                
                // Remove the modal-open class from body
                $('body').removeClass('modal-open');
                
                // Reset body padding
                $('body').css('padding-right', '');
            });
        });
    });
</script>
@endpush