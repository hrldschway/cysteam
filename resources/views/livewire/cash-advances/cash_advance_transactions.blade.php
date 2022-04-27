<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Cash Advance
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $isEditModal ? 'Edit' : 'Create' }} Cash Advance
                    </x-slot>
        
                    <x-slot name="content">
                        @include('livewire.cash-advances.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body">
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
                                                @if (!$cashAdvanceTransaction->payslip)
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
            
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditCashAdvanceModal({{ $cashAdvanceTransaction->id }})"
                                                                        wire:key="edit-cash-advance-{{ $cashAdvanceTransaction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>
            
                                                                <li class="navi-item">
                                                                    <a wire:click="deleteCashAdvanceTransaction({{ $cashAdvanceTransaction->id }})"
                                                                        wire:key="delete-cash-advance-transaction-{{ $cashAdvanceTransaction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @endif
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

@push('scripts')
    <script>
        window.addEventListener('swal:confirmDeleteCashAdvanceTransaction', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete Cash Advance!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDeleteCashAdvanceTransaction(event.detail.cashAdvanceTransactionId);
                }
            });
        });
    </script>
@endpush