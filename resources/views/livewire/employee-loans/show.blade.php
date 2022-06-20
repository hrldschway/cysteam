<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Loan Details
                        </h3>
                    </div>
                </div>
    
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Employee </span>
                                            </td>
    
                                            <td>
                                                <a href="{{ route('employees.show', $employeeLoan->employee->id) }}">
                                                    {{ $employeeLoan->employee->full_name }}
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Benefit Type </span>
                                            </td>
    
                                            <td>
                                                @if ($employeeLoan->employeeBenefitType)
                                                    <a href="{{ route('employeeBenefitTypes.show', $employeeLoan->employeeBenefitType->id) }}">
                                                        {{ $employeeLoan->employeeBenefitType->name }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
    
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Title </span>
                                            </td>
    
                                            <td>
                                                {{ $employeeLoan->title }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Loan Amount </span>
                                            </td>
    
                                            <td>
                                                @money($employeeLoan->loan_amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Balance </span>
                                            </td>
    
                                            <td>
                                                @money($employeeLoan->balance ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Contribution Amount </span>
                                            </td>
    
                                            <td>
                                                @money($employeeLoan->contribution_amount ?? 0, 'PHP')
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

    @include('livewire.employee-loans.employee_loan_payments')
</div>
