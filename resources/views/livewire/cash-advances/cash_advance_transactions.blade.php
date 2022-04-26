<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>

            {{-- @if (!$isPayrollSubmitted)
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateAllowanceModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Add Allowance
                    </x-jet-button>
                </div>
            @endif --}}

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Cash Advance
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isCreateModal">
                    <x-slot name="title">
                        Create Cash Advance
                    </x-slot>
        
                    <x-slot name="content">
                        @include('livewire.cash-advances.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        {{-- <div>
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isCreateAllowanceModal">
                    <x-slot name="title">
                        Add Allowance
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.employee.form.allowance_form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>

            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isEditAllowanceModal">
                    <x-slot name="title">
                        Edit Allowance
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.employee.form.allowance_form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div> --}}

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..." autocomplete="off"/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($cashAdvanceTransactions->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Payslip</th>
                                        <th>Transaction Type</th>
                                        <th class="text-center">Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($cashAdvanceTransactions as $cashAdvanceTransaction)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if ($cashAdvanceTransaction->payslip)
                                                                <a href="{{ route('payslips.show', [
                                                                        $cashAdvanceTransaction->payslip->payroll->id,
                                                                        $cashAdvanceTransaction->payslip->id
                                                                    ]) }}">
                                                                    {{ $cashAdvanceTransaction->payslip->payroll->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cashAdvanceTransaction->transaction_type }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($cashAdvanceTransaction->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                {{-- <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>

                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a wire:click="openEditAllowanceModal({{ $employeeAllowance->id }})" class="navi-link" style="cursor:pointer">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="confirmDeleteAllowance({{ $employeeAllowance->id }})"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div> --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <div class="d-flex justify-content-center">
                                {{ $cashAdvanceTransactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- @push('scripts')
    <script>
        window.addEventListener('swal:confirmDeleteAllowance', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete allowance!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.employeeAllowanceId);
                }
            });
        });
    </script>
@endpush --}}
