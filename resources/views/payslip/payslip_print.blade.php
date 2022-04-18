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
                <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">PAYSLIP</h1>
            </div>
            <div class="d-flex justify-content-between" style="height: 7rem; width: 100%">
                <div class=" d-flex justify-content-between border border-dark rounded-md p-3 mr-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">Employee Name:</span>
                        <span class="text-left font-weight-bold text-xl">Contact Number:</span>
                        <span class="text-left font-weight-bold text-xl">Pay Type:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left text-xl">{{ $payslip->employee->full_name }}</span>
                        <span class="text-left text-xl">{{ $payslip->employee->contact_number }}</span>
                        <span class="text-left text-xl">{{ $payslip->employee->employeeJob->employeeRate->pay_type }}</span>
                    </div>
                </div>
             
                <div class=" d-flex justify-content-between border border-dark rounded-md p-3 ml-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">Payroll:</span>
                        <span class="text-left font-weight-bold text-xl">Date:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left text-xl">
                            {{ $payslip->payroll->name }}
                        </span>
                        <span class="text-left text-xl">
                            {{ Carbon\Carbon::parse($payslip->payroll->start_at)->format('F j, Y') }} - {{ Carbon\Carbon::parse($payslip->payroll->end_at)->format('F j, Y') }}
                        </span>
                    </div>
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