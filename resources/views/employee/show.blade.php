@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employees.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Employee Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Employee Details
                    </h3>
                </div>

                <div class="card-toolbar">
                    <div class="card-toolbar">
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary font-weight-bolder m-2">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>
        
                        <form class="d-inline" action="{{ route('employees.destroy', $employee->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2 btn-delete-employee"
                                type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @livewire('upload-image.upload-image', ['imageId' => $employee->id, 'model' => App\Models\Employee::class])
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> First Name</span>
                                        </td>
                                        <td>
                                            {{ $employee->first_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Middle Name</span>
                                        </td>
                                        <td>
                                            {{ $employee->middle_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Last Name</span>
                                        </td>
                                        <td>
                                            {{ $employee->last_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Gender</span>
                                        </td>
                                        <td>
                                            {{ $employee->gender }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Birthday </span>
                                        </td>
                                        <td>
                                            @if ($employee->birthday)
                                                {{ Carbon\Carbon::parse($employee->birthday)->format('F j, Y') }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Age </span>
                                        </td>
                                        <td>
                                            @if ($employee->birthday)
                                               {{ $employee->birthday = \Carbon\Carbon::parse($employee->birthday)->age }}
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Contact Number</span>
                                        </td>
                                        <td>
                                            {{ $employee->contact_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Address </span>
                                        </td>
                                        <td>
                                            {{ $employee->address }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> User Account: </span>
                                        </td>
                                        <td>
                                            @if($employee->user)
                                                <div class="row justify-content-between">
                                                    <a href="{{ route('users.show', $employee->user->id) }}"
                                                        class="ml-4 mt-2 btn-link">
                                                        {{ $employee->user->email }}
                                                    </a>

                                                    <div class="mr-4">
                                                        <a href="{{ route('employees.attachUserForm', $employee->id) }}"
                                                            class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                            data-title="Change User">
                                                            <i class="la la-edit"></i>
                                                        </a>

                                                        <a href="{{ route('employees.detachUser', $employee->id) }}" class="btn-link">
                                                            <button class="btn btn-sm btn-danger btn-icon" type="submit" data-toggle="tooltip" title='Detach User'>
                                                                <i class="la la-trash"></i>
                                                            </button>
                                                        </a>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="row justify-content-end mr-3">
                                                    <a href="{{ route('employees.attachUserForm', $employee->id) }}"
                                                        class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                        data-title="Attach User">
                                                        <i class="flaticon-add icon-md"></i>
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    @include('employee.job')
    <div class="row d-flex justify-content-end">
        <a class="btn btn-info mr-4 mb-4" href="{{ route('employees.dateTimeRecord', $employee->id) }}">
            <i class="icon-xl la la-arrow-right"></i> Go to Date Time Record (DTR)
        </a>
    </div>
    @livewire('employee.employee-schedule', ['employeeId' => $employee->id])
    @livewire('employee.benefit', ['employeeId' => $employee->id], key('employee-benefit-{{ $employee->id }}'))
    @livewire('employee.allowance', ['employeeId' => $employee->id], key('employee-allowances-{{ $employee->id }}'))

@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-employee').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete employee!",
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