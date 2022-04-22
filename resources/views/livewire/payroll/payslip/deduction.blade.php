<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Deductions
                </h3>
            </div>

            <div class="card-toolbar">
                    @if  (!$payslip->payroll->is_submitted)
                        <div>
                            <x-jet-button wire:click="openCreateDeductionModal" class="btn-primary d-flex mr-2">
                                <i class="icon-lg la la-plus text-white mr-2"></i> Add Deduction
                            </x-jet-button>
                
                            @if ($isDeductionModal)
                                <x-jet-dialog-modal wire:model="isDeductionModal">
                                    <x-slot name="title">
                                        Deduction
                                    </x-slot>
                    
                                    <x-slot name="content">
                                        @include('livewire.payroll.payslip.employee_deduction_form')
                                    </x-slot>
                                </x-jet-dialog-modal>
                            @elseif ($isEditDeductionModal)
                                <x-jet-dialog-modal wire:model="isEditDeductionModal">
                                    <x-slot name="title">
                                        Edit Deduction
                                    </x-slot>
                    
                                    <x-slot name="content">
                                        @include('livewire.payroll.payslip.employee_deduction_form')
                                    </x-slot>
                                </x-jet-dialog-modal>
                            @endif
                        </div>
                    @endif

                @if (!$isDeducted)
                    <div wire:loading.remove wire:target="saveDeductions({{ $payslip->id }})">
                        <a wire:click="saveDeductions({{ $payslip->id }})" class="btn btn-primary d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            SAVE
                        </a>
                    </div>

                    <div wire:loading.block wire:target="saveDeductions({{ $payslip->id }})">
                        <a class="btn btn-primary d-flex" type="button" style="cursor: not-allowed" disable>
                            Saving...
                        </a>
                    </div>
                @else
                    <div>
                        <a class="btn btn-light d-flex" type="button" style="cursor: not-allowed" disable>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            SAVE
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($payslipDeductions->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Source</th>
                                        <th>Employer Share Amount</th>
                                        <th>Employee Share Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($payslipDeductions as $payslipDeduction)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if ($payslipDeduction->source->payslipDeductionType)
                                                                {{ strToUpper(substr($payslipDeduction->source->payslipDeductionType->name, 0, 3)) }}
                                                            @else
                                                                {{ strToUpper(substr($payslipDeduction->source->deduction_source_name, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if ($payslipDeduction->source_type == App\Models\EmployeeBenefit::class)
                                                                <a href="{{ route('employeeBenefits.show', $payslipDeduction->source->id) }}">
                                                                    {{ $payslipDeduction->source->deduction_source_name }}
                                                                </a>
                                                            @elseif ($payslipDeduction->source->payslipDeductionType)
                                                                {{ $payslipDeduction->source->payslipDeductionType->name }}
                                                            @else
                                                                {{ $payslipDeduction->source->deduction_source_name }}
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($payslipDeduction->source_type == App\Models\EmployeeBenefit::class)
                                                            @money($payslipDeduction->source->employer_share_amount ?? 0, 'PHP')
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($payslipDeduction->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                @if (!$payslipDeduction->payslip->payroll->is_submitted)
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
            
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                            <ul class="navi navi-hover">
                                                                @if ($payslipDeduction->source_type == App\Models\EmployeeDeduction::class)
                                                                    <li class="navi-item">
                                                                        <a wire:click="openEditDeductionModal({{ $payslipDeduction->id }})"
                                                                            wire:key="edit-deduction-{{ $payslipDeduction->id }}"
                                                                            class="navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                            <span class="navi-text">Edit</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
            
                                                                @if (!$payslipDeduction->payslip->payroll->is_submitted)
                                                                    <li class="navi-item">
                                                                        <a wire:click="deleteDeduction({{ $payslipDeduction->id }})"
                                                                            wire:key="delete-deduction-{{ $payslipDeduction->id }}"
                                                                            class="navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                            <span class="navi-text">Delete</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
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
                                {{ $payslipDeductions->links() }}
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
        window.addEventListener('swal:confirmDeleteDeduction', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Remove Deduction!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDeleteDeduction(event.detail.payslipDeductionId);
                }
            });
        });
    </script>
@endpush