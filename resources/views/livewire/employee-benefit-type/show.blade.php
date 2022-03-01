<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Employee Benefits
                </h3>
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
                                    <button class="btn btn-secondary" ="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($employeeBenefits->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th class="text-center">Employee Share Amount</th>
                                        <th class="text-center">Employer Share Amount</th>
                                        <th class="text-center">Based on Salary</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($employeeBenefits as $employeeBenefit)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($employeeBenefit->employee->first_name, 0, 3)) }}</div>
                                                    </div>
                                                    
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $employeeBenefit->employee->full_name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeBenefit->employee_share_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>
        
                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($employeeBenefit->employer_share_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($employeeBenefit->is_based_on_salary == 1)
                                                            <i class="fa fa-check text-success"></i>
                                                        @else
                                                            <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                {{ $employeeBenefits->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>