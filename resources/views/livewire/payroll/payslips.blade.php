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
                    Payslips
                </h3>
            </div>

            @if (!$payroll->is_submitted)
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Payslip
                    </x-jet-button>
    
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $payslipId ? 'Edit' : 'Create' }} Payslip
                        </x-slot>
    
                        <x-slot name="content">
                            @if ($payslipId)
                                @include('livewire.payroll.payslip.edit_payslip')
                            @else
                                @include('livewire.payroll.payslip.create_payslip')
                            @endif
                        </x-slot>
    
                    </x-jet-dialog-modal>
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" ="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."
                                 />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" ="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($payslips->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th class="text-center">Gross Pay</th>
                                    <th class="text-center">Total Deductions</th>
                                    <th class="text-center">Net Pay</th>
                                    <th>Remarks</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payslips as $payslip)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($payslip->employee->fullname, 0, 3)) }}</div>
                                            </div>

                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('employees.show', $payslip->employee->id) }}">
                                                        {{ $payslip->employee->full_name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               @money($payslip->gross_pay ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               @money($payslip->total_deductions ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               @money($payslip->amount ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $payslip->remarks }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('payslips.show', [$payroll->id, $payslip->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View</span>
                                                        </a>
                                                    </li>

                                                    @if ($payslip->payslipItems->isEmpty())
                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $payslip->id }})"
                                                                class="navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit </span>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    <li class="navi-item">
                                                        <a wire:click="confirmDeletePayslip({{ $payslip->id }})"
                                                            class="navi-link" style="cursor: pointer">
                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                            <span class="navi-text">Delete</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $payslips->links() }}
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
        window.addEventListener('swal:confirmDeletePayslip', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete payslip",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.payslipId);
                }
            });
        });
    </script>
@endpush