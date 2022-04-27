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
