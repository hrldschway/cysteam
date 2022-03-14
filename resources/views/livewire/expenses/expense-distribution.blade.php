<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10 row">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Expense Distributions
                </h3>
            </div>
            <div class="card-toolbar">
                @if ($expense->is_submitted == 0)
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Expense Distributions
                    </x-jet-button>
        
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $expenseDistributionId ? 'Edit' : 'Create' }} Expense Distributions
                        </x-slot>
            
                        <x-slot name="content">
                            @include('livewire.expenses.expense-distribution.create')
                        </x-slot>
                    </x-jet-dialog-modal>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" name="search"
                                value="{{ request()->get('search') }}" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($expenseDistributions->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="40%">Account Title</th>
                                        <th>Particulars</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expenseDistributions as $expenseDistribution)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @if ($expenseDistribution->accountTitle)
                                                        <a href="{{ route('accountTitles.show', $expenseDistribution->accountTitle->id) }}">
                                                            {{ $expenseDistribution->accountTitle->name }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                {{ $expenseDistribution->particulars }}
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                @money($expenseDistribution->amount ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            @if ($expense->is_submitted == 0)
                                                <a wire:click="confirmDeleteExpenseDistribution({{ $expenseDistribution->id }})"
                                                    class="cursor-pointer">
                                                    <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $expenseDistributions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.addEventListener('swal:confirmDeleteExpenseDistribution', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete Expense Distribution!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                @this.confirmDelete(event.detail.expenseDistributionId);
            }
        });
    });
</script>
@endpush