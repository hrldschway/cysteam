<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Employee Job
                </h3>
            </div>
            @if (!$employeeJob)
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('employeeJobs.create', $employee->id) }}" class="btn btn-primary">
                        <i class="icon-xl la la-plus" text-success mr-5></i>Create Employee Job
                    </a>
                    <!--end::Button-->
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($employeeJob)
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Id Number</th>
                                    <th>Date Joined</th>
                                    <th>Department</th>
                                    <th>Employee Status</th>
                                    <th>Employee Rate</th>
                                    <th>Designation</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $employeeJob->id_number }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::parse($employeeJob->date_of_joining)->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->department->name}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->employee_status}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->employeeRate->name}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->designation}}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('employeeJobs.show', [$employee->id, $employeeJob->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Employee Job Details'>
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('employeeJobs.edit', [$employee->id, $employeeJob->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Job Employee">
                                                <i class="la la-edit"></i>
                                            </a>

                                            <form class="d-inline" action="{{ route('employeeJobs.destroy', [$employee->id, $employeeJob->id])}}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Delete Employee Job'>
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td> --}}

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('employeeJobs.show', [$employee->id, $employeeJob->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View Employee Job</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="{{ route('employeeJobs.edit', [$employee->id, $employeeJob->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit Employee Job </span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <form class="navi-link" action="{{ route('employeeJobs.destroy', [$employee->id, $employeeJob->id])}}"
                                                         method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn-delete-employee-job">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete Employee Job</span>
                                                              </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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