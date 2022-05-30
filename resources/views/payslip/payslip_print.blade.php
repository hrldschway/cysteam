@extends('layouts.admin')

@section('title', 'Payslip Print')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payslips.show', [$payroll->id, $payslip->id]) }}" class="text-primary">Payslip Details </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payslip Print</a>
    </li>
</div>
@endsection

@section('content')
<div class="w-100 d-flex justify-content-end">
    <x-font-family/>
</div>
<div class="DefaultClass" id="font">
    <div class="card card-custom">
        <div class="card-body">
            <div class="printme d-flex justify-content-between mb-4">
                <div>
                    <h1 style="font-weight: 600; letter-spacing: 2px">{{ companyDetails('NAME') }}</h1>
                    <h6>{{ companyDetails('ADDRESS') }}</h6>
                    <h6>Phone: {{ companyDetails('MOBILE_NO') }}, Email: {{companyDetails('EMAIL')}}</h6>
                </div>
                <h1 class="text-center text-success" style="font-weight: 800; letter-spacing: 2px">PAYSLIP</h1>
            </div>
            <div class="d-flex justify-content-between" style="height: 7rem; width: 100%">
                <div class=" d-flex justify-content-between p-3 mr-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">Employee Name:</span>
                        <span class="text-left font-weight-bold text-xl">Employee ID Number:</span>
                        <span class="text-left font-weight-bold text-xl">Contact Number:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left text-xl">{{ $payslip->employee->full_name }}</span>
                        <span class="text-left text-xl">{{ $payslip->employee->employeeJob->id_number }}</span>
                        <span class="text-left text-xl">{{ $payslip->employee->contact_number }}</span>
                    </div>
                </div>
             
                <div class=" d-flex justify-content-between p-3 ml-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">Pay Type:</span>
                        <span class="text-left font-weight-bold text-xl">Payroll:</span>
                        <span class="text-left font-weight-bold text-xl">Pay Date:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left text-xl">{{ $payslip->employee->employeeJob->employeeRate->pay_type }}</span>
                        <span class="text-left text-xl">
                            {{ $payslip->payroll->name }}
                        </span>
                        <span class="text-left text-xl">
                            {{ Carbon\Carbon::parse($payslip->payroll->start_at)->format('F j, Y') }} - {{ Carbon\Carbon::parse($payslip->payroll->end_at)->format('F j, Y') }}
                        </span>
                    </div>
                </div>
            </div>  
            <div class="d-flex">
                <div class="col-6">
                    <div class="d-flex justify-content-center mt-4">
                        <span class="text-xl font-bold">Earnings</span>
                    </div>
                    <div class="col-12 border border-dark mt-2 rounded pt-2">
                        <table class="table">
                            <thead>
                              <tr>
                                <th class="text-left">Particulars </th>
                                <th class="text-right">Amount</th>
                              </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        Basic Salary
                                    </td>
                                    <td class="text-right text-xl p-0">
                                        @money($payslip->salary ?? 0, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        Allowance
                                    </td>
                                    <td class="text-right text-xl p-0">
                                        @money($payslip->employee->total_allowance ?? 0, 'PHP')
                                    </td>
                                </tr>
                                @if ($incomeAdjustments)
                                    <tr>
                                        @foreach ($incomeAdjustments as $incomeAdjustment)
                                            <td class="text-left text-xl p-0">
                                                {{ $incomeAdjustment->remarks}}
                                            </td>
                                            <td class="text-right text-xl p-0">
                                                @money($incomeAdjustment->amount ?? 0, 'PHP')
                                            </td>
                                        @endforeach
                                    </tr>
                                @endIf
                            </tbody>
                        </table>
                    </div>

                    <table class="table mt-1">
                        <tbody>
                            <tr class="bg-light-primary">
                                <td class="text-left text-xl font-weight-bold p-0">
                                    <span class="ml-5">GROSS PAY</span>
                                </td>
                                <td class="text-right text-xl p-0">
                                    <span class="font-weight-bold mr-5">@money($payslip->gross_pay ?? 0, 'PHP')</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-6">
                    <div class="d-flex justify-content-center mt-4">
                        <span class="text-xl font-bold">Deductions</span>
                    </div>
                    <div class="col-12 border border-dark mt-2 rounded pt-2">
                        <table class="table">
                            <thead>
                              <tr>
                                <th class="text-left">Particulars </th>
                                <th class="text-right">Amount</th>
                              </tr>
                            </thead>
                            <tbody>
                                @foreach ($payslip->payslipDeductions as $payslipDeduction)
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        @if ($payslipDeduction->source_type == App\Models\EmployeeBenefit::class)
                                            {{ $payslipDeduction->source->deduction_source_name }}
                                        @elseif ($payslipDeduction->source->payslipDeductionType)
                                            {{ $payslipDeduction->source->payslipDeductionType->name }}
                                        @else
                                            {{ $payslipDeduction->source->deduction_source_name }}
                                        @endif
                                    </td>
                                    <td class="text-right text-xl p-0">
                                        @money($payslipDeduction->amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                                @endforeach

                                @if ($deductionAdjustments)
                                    @foreach ($deductionAdjustments as $deductionAdjustment)
                                        <tr>
                                            <td class="text-left text-xl p-0">
                                                {{ $deductionAdjustment->remarks}}
                                            </td>
                                            <td class="text-right text-xl p-0">
                                                @money($deductionAdjustment->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    @endforeach
                                @endIf

                                @if ($payslip->payslipEmployeeLoans)
                                    @foreach ($payslip->payslipEmployeeLoans as $payslipEmployeeLoan)
                                        <tr>
                                            <td class="text-left text-xl p-0">
                                                {{ $payslipEmployeeLoan->employeeLoan->title}}
                                            </td>
                                            <td class="text-right text-xl p-0">
                                                @money($payslipEmployeeLoan->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    @endforeach
                                @endIf

                                @if ($payslip->cashAdvanceTransactions)
                                    @foreach ($payslip->cashAdvanceTransactions as $cashAdvanceTransaction)
                                        <tr>
                                            <td class="text-left text-xl p-0">
                                                Cash Advance ({{ $cashAdvanceTransaction->date->format('F j, Y') }})
                                            </td>
                                            <td class="text-right text-xl p-0">
                                                @money($cashAdvanceTransaction->pivot->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    @endforeach
                                @endIf
                            </tbody>
                        </table>
                    </div>

                    <table class="table mt-1">
                        <tbody>
                            <tr class="bg-light-danger">
                                <td class="text-left text-xl font-weight-bold p-0">
                                    <span class="ml-5">TOTAL DEDUCTIONS</span>
                                </td>
                                <td class="text-right text-xl p-0">
                                    <span class="font-weight-bold mr-5">@money($payslip->total_deductions ?? 0, 'PHP')</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class=" d-flex">
                <div class="col-6">
                    <div class="col-12 border border-dark mt-2 rounded pt-2">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        Gross Pay
                                    </td>
                                    <td class="text-right text-xl p-0">
                                        @money($payslip->gross_pay ?? 0, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        Total Deductions
                                    </td>
                                    <td class="text-right text-xl p-0">
                                       - @money($payslip->total_deductions ?? 0, 'PHP')
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <table class="table mt-1">
                        <tbody>
                            <tr class="bg-light-success">
                                <td class="text-left text-xl font-weight-bold p-0">
                                    <span class="ml-5">NET PAY</span>
                                </td>
                                <td class="text-right text-xl p-0">
                                    <span class="font-weight-bold mr-5">@money($payslip->amount ?? 0, 'PHP')</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-6">
                    <div class=" d-flex p-3 ml-2">
                        <div class="d-flex flex-col justify-content-between">
                            <span class="text-left font-weight-bolder text-xl">Number of days</span>
                            <span class="text-left font-weight-bold text-xl">Present: {{ $noOfPresent }}</span>
                            <span class="text-left font-weight-bold text-xl">Absent: {{ $noOfAbsent }}</span>
                            <span class="text-left font-weight-bold text-xl">Paid Leave: {{ $noOfPaidLeave }}</span>
                        </div>
                        <div class="d-flex flex-col">
                            <span class="text-left font-weight-bold text-xl"><br></span>
                            <span class="text-left font-weight-bold text-xl">Off: {{ $noOfOff }}</span>
                            <span class="text-left font-weight-bold text-xl">Vacation: {{ $noOfVacation }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex mt-7">
                <div class="col-6">
                    <div class="text-center font-weight-bolder text-xl">Employer Signature</div>
                    <div class="border-bottom border-dark mt-15 mx-20"></div>
                </div>
                <div class="col-6">
                    <div class="text-center font-weight-bolder text-xl">Employee Signature</div>
                    <div class="border-bottom border-dark mt-15 mx-20 mb-20"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-12">
        <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
    </div>
</div>
@endsection