<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Employee Job
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('employeeJobs.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Create Employee Job
                </a>
                <!--end::Button-->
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
                        @if ($employeeJobs->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Full Name</th>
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
                                @foreach ($employeeJobs as $employeeJob)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($employeeJob->employee->full_name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $employeeJob->employee->full_name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $employeeJob->id_number }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::parse($employeeJob->date_of_joining)->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->department->name}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->employee_status}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->employeeRate->employee_type}}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employeeJob->designation}}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('employeeJobs.show', $employeeJob->id) }}"
                                                class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Employee Job Details'>
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('employeeJobs.edit', $employeeJob->id) }}"
                                                class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Job Employee">
                                                <i class="la la-edit"></i>
                                            </a>

                                            <form class="d-inline" action="{{ route('employeeJobs.destroy', $employeeJob->id)}}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Delete Employee Job'>
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $employeeJobs->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

