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
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Payslip Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('payslips.edit', [$payroll->id, $payslip->id]) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('payslips.destroy', [$payroll->id, $payslip->id])}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2 btn-delete-employee-dtr"
                            ="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                    <!--end::Button-->
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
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
                                            <span class="text-muted">Start Date</span>
                                        </td>
                                        <td>
                                            {{ Carbon\Carbon::parse($payslip->start_at)->format('F j, Y') }}
                                        </td>
                                    </tr>
    
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">End Date</span>
                                        </td>
                                        <td>
                                            {{ Carbon\Carbon::parse($payslip->end_at)->format('F j, Y') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Amount</span>
                                        </td>
                                        <td>
                                            {{ $payslip->amount }}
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

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Hours</span>
                                        </td>
                                        <td>
                                            {{ $payslip->total_hours }} Hours
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Deduction</span>
                                        </td>
                                        <td>
                                            @money($payslip->total_deduction ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                
                                </tbody>

                            </table>
                            <!--end: Datatable-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
@livewire('payroll.date-time-record', ['payrollId' => $payroll->id, 'payslipId' => $payslip->id])

@include('payslip.deduction')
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