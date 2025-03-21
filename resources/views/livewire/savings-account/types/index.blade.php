<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3>Savings Account Types</h3>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-primary" wire:click="openModal">
                <i class="fas fa-plus-circle"></i> Add New Type
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input wire:model.debounce.300ms="search" type="text" class="form-control" placeholder="Search types...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Type Name</th>
                            <th>Interest Rate (%)</th>
                            <th>Minimum Balance</th>
                            <th>Other Features</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($savingsAccountTypes as $type)
                            <tr>
                                <td>{{ $type->type_name }}</td>
                                <td>{{ number_format($type->interest_rate, 2) }}%</td>
                                <td>{{ number_format($type->minimum_balance, 2) }}</td>
                                <td>{{ $type->other_features }}</td>
                                <td>
                                    <button wire:click="edit({{ $type->type_id }})" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button wire:click="delete({{ $type->type_id }})" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this savings account type?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No savings account types found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $savingsAccountTypes->links() }}
            </div>
        </div>
    </div>

    <!-- Modal for Create/Edit -->
    @if($isOpen)
    <div class="modal show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $isEdit ? 'Edit' : 'Create' }} Savings Account Type</h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="mb-3">
                            <label for="type_name" class="form-label">Type Name</label>
                            <input type="text" class="form-control @error('type_name') is-invalid @enderror" 
                                  id="type_name" wire:model.defer="type_name">
                            @error('type_name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="interest_rate" class="form-label">Interest Rate (%)</label>
                            <input type="number" step="0.01" class="form-control @error('interest_rate') is-invalid @enderror" 
                                  id="interest_rate" wire:model.defer="interest_rate">
                            @error('interest_rate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="minimum_balance" class="form-label">Minimum Balance</label>
                            <input type="number" step="0.01" class="form-control @error('minimum_balance') is-invalid @enderror" 
                                  id="minimum_balance" wire:model.defer="minimum_balance">
                            @error('minimum_balance') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="other_features" class="form-label">Other Features</label>
                            <textarea class="form-control @error('other_features') is-invalid @enderror" 
                                     id="other_features" wire:model.defer="other_features" rows="3"></textarea>
                            @error('other_features') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                {{ $isEdit ? 'Update' : 'Create' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>