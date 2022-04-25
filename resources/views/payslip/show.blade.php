@extends('layouts.admin')

@section('title', 'Show Payslip')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payslip Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-end">
            <a href="{{ route('payslips.payslipPrint', [$payroll->id, $payslip->id]) }}" class="btn btn-primary m-2">
                <i class="icon-xl la la-eye"></i> Payslip Summary
            </a>
        </div>
        
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Payslip Details
                    </h3>
                </div>
                
                @if ($payslip->payslipItems->isEmpty())
                    <div class="card-toolbar">
                        <form class="d-inline" action="{{ route('payslips.destroy', [$payroll->id, $payslip->id])}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2 btn-delete-employee-dtr"
                                type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employee</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('employees.show', $payslip->employee->id) }}">
                                                {{ $payslip->employee->full_name }}
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Salary</span>
                                        </td>
                                        <td>    
                                            @money($payslip->salary ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Deductions</span>
                                        </td>
                                        <td>
                                            @money($payslip->total_deductions ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Allowance</span>
                                        </td>
                                        <td>    
                                            @money($payslip->employee->total_allowance ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Amount</span>
                                        </td>
                                        <td>    
                                            @money($payslip->amount ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Remarks</span>
                                        </td>
                                        <td>
                                            {{ $payslip->remarks }}
                                        </td>
                                    </tr>
                                    
                                    @if ($payslip->employee->employeeJob)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment Type</span>
                                            </td>
                                            <td>
                                                {{ $payslip->employee->employeeJob->employeeRate->pay_type }}
                                            </td>
                                        </tr>
                                    
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment Rate</span>
                                            </td>
                                            <td>
                                                @money($payslip->employee->employeeJob->employeeRate->salary_rate ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    @livewire('payroll.payslip-item', ["payslipId" => $payslip->id], key('payslip-items'))
    @livewire('payroll.payslip.deduction', ['payslipId' => $payslip->id], key('payslip-deduction'))
    @livewire('payroll.payslip.payslip-adjustment', ['payslipId' => $payslip->id], key('payslip-adjustments-{{ $payslip->id }}'))
    @livewire('employee.allowance', ['payslipId' => $payslip->id, 'employeeId' => $payslip->employee->id], key('payslip-employee-allowances-{{ $payslip->employee->id }}'))
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-payslip').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Employee DTR!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush