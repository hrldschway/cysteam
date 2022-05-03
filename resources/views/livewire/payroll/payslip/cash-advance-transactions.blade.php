<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Cash Advance Transactions
            </h3>
        </div>

        <div class="card-toolbar">
            @if (!$payslip->payroll->is_submitted)
                <div class="btn-group">
                    <x-jet-button wire:click="openAttachCashAdvanceTransactionModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>
                        Create Cash Advance
                    </x-jet-button>

                    <x-jet-dialog-modal wire:model="showAttachCashAdvanceTransaction">
                        <x-slot name="title">
                            Create Cash Advance
                        </x-slot>

                        <x-slot name="content">
                            @include(
                                'payroll.payslip.cash_advance_transaction_form'
                            )
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
            @endif
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($cashAdvanceTransactions)
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($cashAdvanceTransactions as $cashAdvanceTransaction)
                                    <tr>
                                        <td>
                                            <div class="text-dark-75 line-height-sm d-block pb-2">
                                                <span>
                                                    {{ $cashAdvanceTransaction->date->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-dark-75 line-height-sm d-block pb-2">
                                                <span>
                                                    @money($cashAdvanceTransaction->pivot->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            {{-- @if (!$payslipDeduction->payslip->payroll->is_submitted)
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
                                                            @if ($payslipDeduction->source_type == App\Models\EmployeeDeduction::class)
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditDeductionModal({{ $payslipDeduction->id }})"
                                                                        wire:key="edit-deduction-{{ $payslipDeduction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>
                                                            @endif

                                                            @if (!$payslipDeduction->payslip->payroll->is_submitted)
                                                                <li class="navi-item">
                                                                    <a wire:click="deleteDeduction({{ $payslipDeduction->id }})"
                                                                        wire:key="delete-deduction-{{ $payslipDeduction->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center">
                            {{ $cashAdvanceTransactions->links() }}
                        </div>
                    @else
                        <h2 class="text-center">No Cash Advance Transactions</h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
