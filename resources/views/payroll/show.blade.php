@extends('layouts.admin')

@section('title', 'Show Payroll ')

@section('breadcrumb-items')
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
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Payroll Details
                    </h3>
                </div>
                
                @if ($payroll->payslips->isEmpty())
                    <div class="card-toolbar">
                        <a href="{{ route('payrolls.edit', $payroll->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>

                        <form class="d-inline" action="{{ route('payrolls.destroy', $payroll->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2 btn-delete-payroll"
                                ="submit">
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
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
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
                                            {{ $payroll->description}}  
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
@livewire('payroll.payslips', ['payrollId' => $payroll->id])
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-payroll').on('click', function(e) {
                var form =  $(this).closest("form");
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
@endpush