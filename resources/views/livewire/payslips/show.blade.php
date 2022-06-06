<div>
    <div class="row">
        <div class="col-md-12">

            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Payslip Details
                        </h3>
                    </div>

                    @if ($payslip->payslipItems->isNotEmpty())
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('payslips.payslipPrint', [$payroll->id, $payslip->id]) }}"
                                class="text-info underline text-xl m-auto" target="_blank"> View Payslip Summary
                            </a>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Employee</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('employees.show', $payslip->employee->id) }}">
                                                    {{ $payslip->employee->full_name }}
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Salary</span>
                                            </td>
                                            <td>
                                                @money($payslip->salary ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Deductions</span>
                                            </td>
                                            <td>
                                                @money($payslip->total_deductions ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Total Allowance</span>
                                            </td>
                                            <td>
                                                @money($payslip->employee->total_allowance ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Total Amount</span>
                                            </td>
                                            <td>
                                                @money($payslip->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remarks</span>
                                            </td>
                                            <td>
                                                {{ $payslip->remarks }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment Type</span>
                                            </td>
                                            <td>
                                                @if ($payslip->employee->employeeJob)
                                                    {{ $payslip->employee->employeeJob->employeeRate->pay_type }}
                                                @else
                                                    <a href="{{ route('employeeJobs.create', $payslip->employee->id) }}"
                                                        class="btn btn-light-primary mr-1" target="_blank">
                                                        <div class="d-flex">
                                                            <span>Click Here to add Employee Job</span>
                                                        </div>
                                                    </a>
                                                    <a href="#"
                                                        class="btn btn-icon btn-light-primary pulse pulse-primary mr-5">
                                                        <i class="flaticon2-information"></i>
                                                        <span class="pulse-ring"></span>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment Rate</span>
                                            </td>
                                            <td>
                                                @if ($payslip->employee->employeeJob)
                                                    @money($payslip->employee->employeeJob->employeeRate->salary_rate ??
                                                    0, 'PHP')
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

    <div class="card mb-4 bg-dark">
        <h3 class="p-1 text-center text-white">Earnings</h3>
    </div>

    @livewire('payroll.payslip-item', ["payslipId" => $payslip->id], key('payslip-{{ $payslip->id }}-items'))

    @livewire('employee.allowance', ['payslipId' => $payslip->id, 'employeeId' => $payslip->employee->id],
    key('payslip-employee-allowances-{{ $payslip->employee->id }}'))

    <div class="card mb-2 bg-dark">
        <h3 class="p-1 text-center text-white">Deductions</h3>
    </div>
    @livewire('payroll.payslip.deduction', ['payslipId' => $payslip->id], key('payslip-{{ $payslip->id }}-deduction'))

    @livewire('payroll.payslip.cash-advance-transactions', ['payslipId' => $payslip->id],
    key('payslip-{{ $payslip->id }}-cash-advance-transactions'))
    
    @livewire('payroll.payslip.loan', ['payslipId' => $payslip->id], key('payslip-{{ $payslip->id }}->employee-loan'))

    <div class="card mb-2 bg-dark">
        <h3 class="p-1 text-center text-white">Others</h3>
    </div>

    @livewire('payroll.payslip.payslip-adjustment', ['payslipId' => $payslip->id],
    key('payslip-adjustments-{{ $payslip->id }}'))

</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-payslip').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Payslip!",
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
