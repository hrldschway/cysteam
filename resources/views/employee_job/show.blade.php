@extends('layouts.admin')

@section('title', 'Show Employee Job ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employees.show', $employee->id) }}" class="text-primary">Employee Details </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Employee Job Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Employee Job Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('employeeJobs.edit', [$employee->id, $employeeJob->id]) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('employeeJobs.destroy', [$employee->id, $employeeJob->id])}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2 btn-delete-employee-job"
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
                                            {{ $employeeJob->employee->full_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> ID Number</span>
                                        </td>
                                        <td>
                                            {{ $employeeJob->id_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date Joined</span>
                                        </td>
                                        <td>
                                            @if ($employeeJob->date_of_joining)
                                                {{ Carbon\Carbon::parse($employeeJob->date_of_joining)->format('F j, Y') }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Department</span>
                                        </td>
                                        <td>
                                            {{ $employeeJob->department->name }}  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employee Status</span>
                                        </td>
                                        <td>
                                            {{ $employeeJob->employee_status }}  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employee Rate</span>
                                        </td>
                                        <td>
                                            {{ $employeeJob->employeeRate->name }}  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Designation</span>
                                        </td>
                                        <td>
                                            {{ $employeeJob->designation }}  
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-employee-job').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Employee Job!",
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