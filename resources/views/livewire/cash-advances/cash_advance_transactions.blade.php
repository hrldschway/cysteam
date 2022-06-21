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
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Payslip</th>
                                        <th class="text-center">Description</th>
                                        <th class="text-center">Transaction Type</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">Balance</th>
                                        <th class="text-center">Date</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($cashAdvanceTransactions as $cashAdvanceTransaction)
                                        <tr>
                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    &nbsp;
                                                </span>
                                            </td>

                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                    {{ $cashAdvanceTransaction->description }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                    {{ $cashAdvanceTransaction->transaction_type }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                    @money($cashAdvanceTransaction->amount ?? 0, 'PHP')
                                                </span>
                                            </td>

                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                    @money($cashAdvanceTransaction->balance_amount ?? 0, 'PHP')
                                                </span>
                                            </td>

                                            <td>
                                                <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                    {{ $cashAdvanceTransaction->date->format('F j, Y') }}
                                                </span>
                                            </td>

                                            <td class="text-right">
                                                @if ($cashAdvanceTransaction->payslips()->doesntExist())
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#"
                                                            class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>

                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                            style="">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditCashAdvanceModal({{ $cashAdvanceTransaction->id }})"
                                                                        wire:key="edit-cash-advance-{{ $cashAdvanceTransaction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>

                                                                <li class="navi-item">
                                                                    <a wire:click="confirmDeleteCashAdvanceTransaction({{ $cashAdvanceTransaction->id }})"
                                                                        wire:key="delete-cash-advance-transaction-{{ $cashAdvanceTransaction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>

                                        @php $paidAmount = 0; @endphp
                                        @foreach ($cashAdvanceTransaction->payslips as $payslip)
                                            <tr>
                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3">
                                                        <a href="{{ route('payslips.show', [$payslip->payroll_id, $payslip->id]) }}"
                                                            target="_blank">
                                                            Payslip #{{ $payslip->id }}
                                                        </a>
                                                        paid to Cash Advance
                                                        #{{ $cashAdvanceTransaction->id }}
                                                        ({{ $cashAdvanceTransaction->description }})
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                        Payment
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                        Sub
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                        @money($payslip->pivot->amount ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                        @php $paidAmount += $payslip->pivot->amount @endphp
                                                        @if ($cashAdvanceTransaction->amount - $paidAmount == 0)
                                                            <span class="badge badge-success">Fully Paid</span>
                                                        @else
                                                            @money($cashAdvanceTransaction->amount - $paidAmount ?? 0,
                                                            'PHP')
                                                        @endif
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="line-height-sm d-block pt-3 pb-3 text-center">
                                                        {{ $payslip->pivot->created_at->format('F j, Y') }}
                                                    </span>
                                                </td>

                                                <td>
                                                    &nbsp;
                                                </td>
                                            </tr>
                                        @endforeach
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
