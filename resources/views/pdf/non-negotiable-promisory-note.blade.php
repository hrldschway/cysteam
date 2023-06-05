<!DOCTYPE html>
<html>

<head>
    <title>
        Non-negotiable Promissory Note
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid black;
        }

        .no-border {
            border: 0;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 10px;
        }

        .text-white {
            color: white;
        }

        td {
            font-weight: normal;
            font-size: 10px;
            padding: 3.7px;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: start;
        }

        .text-right {
            text-align: right;
        }

        .blank-space {
            line-height: 3;
        }

        .font-bold {
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }

        .no-border {
            border: none;
        }

        .ml-10 {
            margin-left: 50px;
        }

        .receipt-info {
            font-size: 12px;
        }

        /* .mt-20 {
            margin-top: 70px;
        } */

        .mt-60 {
            margin-top: 60px;
        }

        .mt-10 {
            margin-top: 10px;
        }

        .mb-10 {
            margin-bottom: 20px;
        }

        .mt-sales {
            margin-top: 35px;
        }
        
        .blank-space {
            line-height: 25px;
        }

        .text-sm {
            font-size: 10px;
        }

        .text-lg {
            font-size: 14px;
        }

        .d-inline {
            display: inline;
        }

        .d-block {
            display: block;
        }

        .text-xl {
            font-size: 16px;
        }

        .text-md {
            font-size: 13px;
        }

        .text-header {
            font-size: 16px;
        }

        .mt-items {
            margin-top: 40px;
        }

        .px-2 {
            padding-top: 2px;
            padding-bottom: 2px;
        }

        .p-5 {
            padding: 10px;
        }

        .bb-1 {
            border-bottom: 1px solid black;
        }

        .w-100 {
            width: 100%;
        }

        .font-bold {
            font-weight: bold;
        }

        .font-normal {
            font-weight: normal;
        }

        .mb-2 {
            margin-bottom: 2px
        }

        .whitespace-nowrap {
            white-space: nowrap
        }

        .float-right {
            float: right;
        }

        .float-left {
            float: left;
        }

        .ml-10 {
            margin-left: 10px;
        }

        .ml-25 {
            margin-left: 25px;
        }

        .ml-50 {
            margin-left: 50px;
        }

        .ml-75 {
            margin-left: 75px;
        }

        .text-underline {
            border-bottom: 1px solid black;
        }

        .mt-50 {
            margin-top: 50px;
        }

        .mt-30 {
            margin-top: 30px
        }

        .mt-10 {
            margin-top: 10px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mt-80 {
            margin-top: 80px;
        }

        .mt-70 {
            margin-top: 70px;
        }

        .mt-100 {
            margin-top: 100px;
        }

        .w-235 {
            width: 235px;
        }

        .w-250 {
            width: 250px;
        }

        .w-400 {
            width: 400px;
        }

        .w-450 {
            width: 450px;
        }

        .w-620 {
            width: 620px;
        }

        .w-500 {
            width: 500px;
        }

        .w-600 {
            width: 600px;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

    </style>
</head>

<body>
    @php
        $firstDueDate = $loan->amortizationSchedules()->min('due_date');
        $maturityDate = $loan->amortizationSchedules()->max('due_date');
    @endphp
    <div class="w-100 text-center" style="line-height: 12px">
        <h1 class="text-xl font-bold">NON-NEGOTIABLE PROMISSORY NOTE</h1>
        <h1 class="text-xl font-bold">WITH DEED OF ASSIGNMENT</h1>
    </div>
    <div class="w-100">
        <h1 class="text-lg font-normal float-left">PRINCIPAL BORROWER</h1>
        <h1 class="float-right">{{ $loan->loan_number }}</h1>
    </div>
    <div class="w-100 mt-items">
        <h1 class="text-md font-normal float-left">Loan Amount: <span class="ml-10 font-bold">PHP {{ number_format($loan->amount, 2) }}</span></h1>
        <h1 class="text-md float-right font-normal">Date: <span class="ml-10 font-bold">{{ date('F j, Y') }}</span></h1>
    </div>

    <div class="w-100 mt-50">
        <div class="ml-50">
            <span class="text-md font-normal float-left">For the value received, I</span>
            <span class="text-md font-bold float-right text-center text-underline w-500">{{ $loan->borrower->name }}</span>
        </div>
        <div class="mt-20">
            <span class="text-md font-normal float-left">an employee of</span>
            <span class="text-md font-bold float-right text-center text-underline w-600">{{ $loan->borrower->company ? $loan->borrower->company : 'N/A' }}</span>
        </div>
        <div class="mt-20">
            <span class="text-md font-normal float-left">and resident of</span>
            <span class="text-md ml-50 float-left font-bold text-center text-underline w-500">
                {{ $loan->borrower->address != '' ? $loan->borrower->address : 'N/A' }}
            </span>
            <span class="text-md float-right font-normal">, promise to</span>
        </div>
        <div class="mt-20">
            <span class="text-md font-normal float-left">pay {{ companyDetails('Name') }}. the sum of</span>
            <span class="text-md font-bold float-right text-center text-underline w-620 whitespace-nowrap">
                {{ convertNumberToWords($loan->amount) }} (P{{ number_format($loan->amount, 2) }})
            </span>
        </div>
        <div class="mt-20">
            <span class="text-md float-left">starting on</span>
            <span class="text-md float-left font-bold float-right text-center text-underline w-450 ml-25 text-uppercase">{{ date('F j, Y', strtotime($firstDueDate)) }} - {{ date('F j, Y', strtotime($maturityDate)) }}</span>
            <span class="text-md float-right">with interest rate thereon of</span>
        </div>
        <div class="mt-20">
            <span class="text-md float-left">two percent (2%) per month, subject to the following terms and conditions:</span>
        </div>
        @if($loan->loanPromissoryNote)
            <div class="mt-60">
                <span class="text-md">
                    {!! nl2br($loan->loanPromissoryNote->message) !!}
                </span>
            </div>
            <div class="mt-30">
                <span class="text-md float-left">
                    I do hereby grant &nbsp;
                </span>
                <span class="font-bold float-left text-underline">{{ companyDetails('Manager') }}</span>
                <span class="text-md float-left">
                    , the full power
                    and authority to collect and receive and give acquittance for the same or any 
                </span>
            </div>
            <div class="mt-20">
                <span class="text-md float-left">
                    part thereof,
                    in my name or otherwise.
                </span>
            </div>
        @else
            <div class="mt-60">
                <span class="text-md float-left">
                    1. For the payment of all installments or amounts 
                    due and demandable under this Promissory Note, I hereby
                    assign my ATM
                </span>
            </div>
            <div class="mt-20">
                <span class="text-md float-left">Card Number</span>
                <span class="text-md float-left font-bold float-right text-center text-underline w-400 ml-25">&nbsp;</span>
                <span class="text-md float-left ml-25">&nbsp;under Savings Account Number</span>
            </div>
            <div class="mt-20">
                <span class="text-md float-left font-bold text-center text-underline w-235">&nbsp;</span>
                <span class="text-md float-left">with</span>
                <span class="text-md float-left font-bold text-center text-underline w-235">&nbsp;</span>
                <span class="text-md float-left ml-25">where my salaries and wages from</span>
            </div>
            <div class="mt-20">
                <span class="text-md float-left">my employer,&nbsp;&nbsp;</span>
                <span class="text-md float-left font-bold text-center text-underline">{{ $loan->borrower->company ? $loan->borrower->company : 'N/A' }}</span>
                <span class="text-md float-left">&nbsp;&nbsp;are being credited.</span>
            </div>
            <div class="mt-50">
                <span class="text-md float-left">
                    2. Penalty of One Percent (1%) every 15 days or a total of Two Percent (2%)
                    per month based on the principal amount will be applied in case payments are not
                    made on the due dates;
                </span>
            </div>
            <div class="mt-60">
                <span class="text-md float-left">
                    3. Payments made for interests, penalties and processing fee are subject for 12% VAT;
                </span>
            </div>
            <div class="mt-50">
                <span class="text-md float-left">
                    4. Upon release and signing of this agreement, the borrower shall pay One Percent (1%)
                    of the principal as processing fee;
                </span>
            </div>
            <div class="mt-50">
                <span class="text-md float-left">
                    5. In case of seperation from my present employer and failure to be continue my obligation,
                    I agree that any amount due in this Promissory Note shall become due and demandable;
                </span>
            </div>
            <div class="mt-60">
                <span class="text-md float-left">
                    6. I hereby agree to deposit at least <span class="font-bold">{{ companyDetails('LOAN_SECURITY_DEPOSIT') }}
                    each month as loan security deposit.</span>
                </span>
            </div>
            <div class="mt-60">
                <span class="text-md float-left">
                    I do hereby grant &nbsp;
                </span>
                <span class="font-bold float-left text-underline">{{ companyDetails('Manager') }}</span>
                <span class="text-md float-left">
                    , the full power
                    and authority to collect and receive and give acquittance for the same or any 
                </span>
            </div>
            <div class="mt-20">
                <span class="text-md float-left">
                    part thereof,
                    in my name or otherwise.
                </span>
            </div>
        @endif
    </div>
    <div class="mt-80">
        <span class="text-md">Conforme:</span>
    </div>
    <div>
        <span class="text-md ml-75 font-bold float-left text-center text-underline w-250">{{ $loan->borrower->name }}</span>
        <span class="text-md ml-75 font-bold float-right text-center w-250">{{ companyDetails('Name') }}</span>
    </div>
    <div class="mt-20">
        <span class="text-md ml-75 float-left text-center w-250">Signature Over Printed Name</span>
    </div>
    <div class="mt-70">
        <span class="text-md">Witness:</span>
    </div>
    <div>
        <span class="text-md ml-75 font-bold float-left text-center text-underline w-250">&nbsp;</span>
        <span class="text-md ml-75 font-bold float-right text-center text-underline w-250">&nbsp;</span>
    </div>
</body>

</html>
