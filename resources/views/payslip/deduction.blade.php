<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Deduction
                </h3>
            </div>
        </div>
        <div class="card-body">
            @include('payslip.attach.deduction_form')
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        {{-- @if ($dateTimeRecords->isNotEmpty()) --}}
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Employee Benefit</th>
                                    <th>Amount</th>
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
                                                    {{ strToUpper(substr($employeeBenefit->employeeBenefitType->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $employeeBenefit->employeeBenefitType->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($employeeBenefit->amount ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="text-right">
                                            <div class="d-inline-flex">
                                                {{-- <a href=""
                                                        class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip">
                                                        <i class="la la-eye"></i>
                                                </a> --}}
                                                <form method="POST" class="d-inline" action="{{ route('payslips.detachEmployeeBenefit', [$payroll->id, $payslip->id, $employeeBenefit->id]) }}">
                                                        @csrf

                                                        <input name="_method" type="hidden" value="DELETE">
                                                        <button type="submit" class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Delete'><i class="la la-trash"></i></button>
                                                </form>
                                            </div>
                                         </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>