@extends('layouts.admin')

@section('title', 'Show Department ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('departments.index') }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Department Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Department Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('departments.destroy', $department->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2 btn-delete-department"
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
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $department->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Number of Employee</span>
                                        </td>
                                        <td>
                                            {{ $department->employee_count }}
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
@livewire('department.employee', ['departmentId' => $department->id])
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-department').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Department!",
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