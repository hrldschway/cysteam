<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Department Employee
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <thead>
                            <th>Name</th>
                            <th class="text-center">Contact Number</th>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                             <div class="symbol-label font-size-h5">
                                                @if($employee->full_name )
                                                    {{ strToUpper(substr($employee->full_name, 0, 3)) }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if($employee->full_name)
                                                    {{ $employee->full_name }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    {{ $employee->contact_number }} 
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($employees, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $employees->links() }}
                    </div>
                    @endif
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>