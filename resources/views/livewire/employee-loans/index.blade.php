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
                    Employee Loans
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Loan
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $isEditLoanModal ? 'Edit' : 'Create' }}  Loan
                    </x-slot>
        
                    <x-slot name="content">
                        @include('livewire.employee-loans.form')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."
                                 />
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
                        @if ($employeeLoans->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Benefit Type</th>
                                        <th>Title</th>
                                        <th>Loan Amount</th>
                                        <th>Balance</th>
                                        <th>Contribution Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($employeeLoans as $employeeLoan)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($employeeLoan->employee->full_name, 0, 3)) }}</div>
                                                    </div>

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('employees.show', $employeeLoan->employee->id) }}">
                                                                {{ $employeeLoan->employee->full_name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if ($employeeLoan->employeeBenefitType)
                                                                <a href="{{ route('employeeBenefitTypes.show', $employeeLoan->employeeBenefitType->id) }}">
                                                                    {{ $employeeLoan->employeeBenefitType->name }}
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
                                                            {{ $employeeLoan->title }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeLoan->loan_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeLoan->balance ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeLoan->contribution_amount ?? 0, 'PHP')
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
                                                                <a href="{{ route('employeeLoans.show', $employeeLoan->id) }}" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                    <span class="navi-text">Loan Details</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="openLoanEditModal({{ $employeeLoan->id }})"
                                                                    wire:key="edit-employee-loan-{{ $employeeLoan->id }}"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            @if ($employeeLoan->employeeLoanPayments->isEmpty())
                                                                <li class="navi-item">
                                                                    <a wire:click="deleteEmployeeLoan({{ $employeeLoan->id }})"
                                                                        wire:key="delete-employee-loan-{{ $employeeLoan->id }}"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                {{ $employeeLoans->links() }}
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
        window.addEventListener('swal:confirmDeleteEmployeeLoan', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete Loan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDeleteEmployeeLoan(event.detail.employeeLoanId);
                }
            });
        });
    </script>
@endpush