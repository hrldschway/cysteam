@extends('layouts.admin')

@section('title', 'Show Payroll ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.index') }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payroll Details</a>
    </li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-end m-2">
                @if (!$payroll->payslips()->where('is_done', false)->count() &&
                    !$isNotDeductedCount && !$payroll->is_submitted)
                    <div class="card-toolbar">
                        <a href="{{ route('payrolls.submit', $payroll->id) }}"
                            class="btn btn-primary btn-submit-payroll">
                            <i class="icon-xl la la-send" text-success mr-5></i> Submit
                        </a>
                    </div>
                    @elseif ($payroll->is_submitted)
                    <div class="card-toolbar">
                        <button class="btn btn-secondary" disabled style="cursor: not-allowed">
                            <i class="icon-xl la la-send" text-secondary mr-5></i> Submit
                        </button>
                    </div>
                @endif
            </div>
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Payroll Details
                        </h3>
                    </div>

                    <div class="card-toolbar">
                        @if ($payroll->payslips()->doesntExist())
                            <form class="d-inline" action="{{ route('payrolls.destroy', $payroll->id) }}"
                                method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger font-weight-bolder m-2 btn-delete-payroll" type="submit">
                                    <i class="icon-xl la la-trash"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('payrolls.payrollPrint', $payroll->id) }}" target="_blank" class="text-info underline m-2 text-xl">
                                View Payroll Summary
                            </a>

                            <div class="d-flex align-items-center">
                                <a href="{{ route('payrolls.payrollSummaryExport', $payroll->id) }}" class="btn btn-primary font-weight-bolder mr-2">
                                    <i class="icon-xl la la-receipt"></i> Export
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Name</span>
                                            </td>
                                            <td>
                                                {{ $payroll->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Start Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($payroll->start_at)->format('F j, Y') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> End Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($payroll->end_at)->format('F j, Y') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Description</span>
                                            </td>
                                            <td>
                                                {{ $payroll->description }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Amount</span>
                                            </td>
                                            <td>
                                                @money($payroll->amount ?? 0, 'PHP')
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
    @livewire('payroll.holidays', ['payrollId' => $payroll->id], key('holidays-{{ $payroll->id }}'))
    @livewire('payroll.payslips', ['payrollId' => $payroll->id], key('payslips-{{ $payroll->id }}'))
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-payroll').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Payroll!",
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

    <script>
        $(document).ready(function(e) {
            $('.btn-submit-payroll').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-payroll').attr('href');
                    }
                });
            });
        });
    </script>
@endpush
