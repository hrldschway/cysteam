@extends('layouts.admin')

@section('title', 'Payslip Print')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payroll Print</a>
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
                <div>
                    <h1 class="text-center text-success" style="font-weight: 800; letter-spacing: 2px">{{ $payroll->name }} Payroll</h1>
                    <h6>Payroll Period: {{ Carbon\Carbon::parse($payroll->start_at)->format('F j, Y') }} to {{ Carbon\Carbon::parse($payroll->end_at)->format('F j, Y') }}</h6>
                </div>
            </div> 

            <div class="row">
                <div class="d-flex justify-content-center mt-4">
                    <span class="text-xl font-bold">Employees</span>
                </div>
                <div class="col-12 border border-dark mt-2 rounded pt-2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-left">ID Number </th>
                                <th class="text-left">Name</th>
                                <th class="text-left">Gross Pay</th>
                                <th class="text-center">Total Deductions</th>
                                <th class="text-right">Net Pay</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payroll->payslips as $payslip)
                                <tr>
                                    <td class="text-left">{{ $payslip->employee->employeeJob->id_number }}</td>
                                    <td class="text-left">{{ $payslip->employee->full_name }}</td>
                                    <td class="text-left">@money($payslip->gross_pay ?? 0, 'PHP')</td>
                                    <td class="text-center">@money($payslip->total_deductions ?? 0, 'PHP')</td>
                                    <td class="text-right">@money($payslip->amount ?? 0, 'PHP')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>
                <table class="table mt-1">
                    <tbody>
                        <tr>
                            <td class="" style="width: 15%"></td>
                            <td class="text-left text-xl font-weight-bold p-0" style="width: 33%">
                                TOTAL
                            </td>
                            <td class="text-left text-xl p-0"  style="width: 18%">
                                <span class="font-weight-bold">@money($totalGrossPay ?? 0, 'PHP')</span>
                            </td>
                            <td class="text-center text-xl p-0"  style="width: 18%">
                                <span class="font-weight-bold">@money($totalDeductions ?? 0, 'PHP')</span>
                            </td>
                            <td class="text-right mr-10 text-xl p-0"  style="width: 18%">
                                <span class="font-weight-bold">@money($totalNetPay ?? 0, 'PHP')</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="d-flex justify-content-center mt-4">
                    <span class="text-xl font-bold">List of Deductions to Payable</span>
                </div>
                <div class="col-12 border border-dark mt-2 rounded pt-2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-left">Particular</th>
                                <th class="text-center">Employee Share</th>
                                <th class="text-center">Employer Share</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employeeBenefitTypes as $employeeBenefitType)
                                <tr>
                                    <td class="text-left">{{ $employeeBenefitType->name }}</td>
                                    <td class="text-center">@money($employeeBenefitType->total_employee_share_amount ?? 0, 'PHP')</td>
                                    <td class="text-center">@money($employeeBenefitType->total_employer_share_amount ?? 0, 'PHP')</td>
                                    <td class="text-right">
                                         @money($employeeBenefitType->total_employee_share_amount + $employeeBenefitType->total_employer_share_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endforeach
                            @foreach ($payslipDeductionTypes as $payslipDeductionType)
                                <tr>
                                    <td class="text-left">{{ $payslipDeductionType->name }}</td>
                                    <td class="text-center">@money($payslipDeductionType->amount ?? 0, 'PHP')</td>
                                    <td class="text-center">@money($payslipDeductionType->total_employer_share_amount ?? 0, 'PHP')</td>
                                    <td class="text-right">
                                         @money($payslipDeductionType->amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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