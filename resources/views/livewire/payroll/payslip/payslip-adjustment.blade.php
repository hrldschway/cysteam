<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Adjustments
                </h3>
            </div>

            @if  (!$payslip->payroll->is_submitted)
                <div class="card-toolbar">
                    <div>
                        <x-jet-button wire:click="openCreateModal" class="btn-primary d-flex mr-2">
                            <i class="icon-lg la la-plus text-white mr-2"></i> Add Adjustment
                        </x-jet-button>

                        @if ($isCreateModal)
                            <x-jet-dialog-modal wire:model="isCreateModal">
                                <x-slot name="title">
                                    Payslip Adjustment
                                </x-slot>
                
                                <x-slot name="content">
                                    @include('livewire.payroll.payslip.form.payslip_adjustment')
                                </x-slot>
                            </x-jet-dialog-modal>
                        @else
                            <x-jet-dialog-modal wire:model="isEditModal">
                                <x-slot name="title">
                                    Edit Payslip Adjustment
                                </x-slot>
                
                                <x-slot name="content">
                                    @include('livewire.payroll.payslip.form.payslip_adjustment')
                                </x-slot>
                            </x-jet-dialog-modal>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($payslipAdjustments->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Payslip</th>
                                        <th>Amount</th>
                                        <th>Adjustment Type</th>
                                        <th>Remarks</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($payslipAdjustments as $payslipAdjustment)
                                        <tr>
                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($payslipAdjustment->referencePayslip)
                                                            <a href="{{ route('payslips.show', [$payslipAdjustment->referencePayslip->payroll->id, $payslipAdjustment->referencePayslip->id]) }}">
                                                                {{ $payslipAdjustment->referencePayslip->payroll->name }}
                                                                (Amount: @money($payslipAdjustment->referencePayslip->amount ?? 0, 'PHP'))
                                                            </a>
                                                        @else
                                                            <span>N/A</span>
                                                        @endIf
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($payslipAdjustment->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $payslipAdjustment->payslip_adjustment_type }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $payslipAdjustment->remarks }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                @if (!$payslipAdjustment->payslip->payroll->is_submitted)
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
            
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditModal({{ $payslipAdjustment->id }})"
                                                                        wire:key="edit-adjustment-{{ $payslipAdjustment->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>

                                                                <li class="navi-item">
                                                                    <a wire:click="deleteAdjustment({{ $payslipAdjustment->id }})"
                                                                        wire:key="delete-deduction-{{ $payslipAdjustment->id }}"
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
                                {{ $payslipAdjustments->links() }}
                            </div>
                        @else
                        <h3 class="text-center">No Adjustments Attached</h3>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirmDeleteAdjustment', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete Adjustment!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDeleteAdjustment(event.detail.payslipAdjustmentId);
                }
            });
        });
    </script>
@endpush