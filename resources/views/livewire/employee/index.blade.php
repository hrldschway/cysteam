<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Employees
                </h3>
            </div>
            <div class="card-toolbar">
                <a class="btn btn-primary m-2 float-right" href="{{ route('employees.employeeImportForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>

                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Create Employee
                </a>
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
                        @if ($employees->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Contact No.</th>
                                    <th>Age</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employees as $employee)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($employee->first_name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $employee->first_name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $employee->last_name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $employee->contact_number }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                               {{ $employee->birthday = \Carbon\Carbon::parse($employee->birthday)->age }}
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
                                                        <a href="{{ route('employees.show', $employee->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View Employee Details</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a href="{{ route('employees.edit', $employee->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit Employee</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                                          method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a class="btn-delete-employee navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete Employee</span>
                                                            </a>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $employees->links() }}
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
