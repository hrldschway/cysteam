<!DOCTYPE html>
<html>

<head>
    <title>
        Amortization Schedule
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

        .mt-20 {
            margin-top: 70px;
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

        .text-lg {
            font-size: 14px;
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

        .mb-2 {
            margin-bottom: 2px
        }

        .whitespace-nowrap {
            white-space: nowrap
        }
    </style>
</head>

<body>
    <table class="no-border">
        <tbody>
            <tr class="no-border">
                @php
                    $firstDueDate = $loan->amortizationSchedules()->min('due_date');
                    $maturityDate = $loan->amortizationSchedules()->max('due_date');
                    $monthlyAmount = $loan->amortizationSchedules()->first();
                @endphp
                <td class="text-md no-border">
                    Customer Name:
                </td>
                <td class="text-md no-border">
                    {{ $loan->borrower->name }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border">
                    Loan Number: 
                </td>
                <td class="text-md no-border text-right">
                    {{ $loan->loan_number }}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md no-border">
                    Customer Number:
                </td>
                <td class="text-md no-border">
                    {{ $loan->borrower->borrower_no }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border">
                    Company: 
                </td>
                <td class="text-md no-border text-right">
                    {{ $loan->borrower->company }}
                </td>
            </tr> 
            <tr class="no-border">
                <td class="text-md no-border">
                    Contact Number:
                </td>
                <td class="text-md no-border">
                    {{ $loan->borrower->customer->contact_number }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border">
                    Address: 
                </td>
                <td class="text-md no-border text-right">
                    {{ $loan->borrower->address }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="mt-10 bt-1 bb-1 w-100 mb-2"></div>
    <div class="bt-1 bb-1 w-100"></div>

    <table class="no-border">
        <tbody>
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Date Granted:
                </td>
                <td class="text-md no-border">
                    {{ date('d-M-y', strtotime($loan->loanApplication->released_date)) }}
                </td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    Principal Amount: 
                </td>
                <td class="text-md no-border text-right">
                    PHP {{ number_format($loan->amount, 2) }}
                </td>
            </tr> 
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Maturity Date:
                </td>
                <td class="text-md no-border">
                    {{ date('d-M-y', strtotime($maturityDate)) }}
                </td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    Interest Amount: 
                </td>
                <td class="text-md no-border text-right">
                    PHP {{ number_format($loan->total_interest, 2) }}
                </td>
            </tr> 
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Paying Period:
                </td>
                <td class="text-md no-border">
                    {{ floatval($loan->terms) }} Month(s)
                </td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    Total Vat Amount: 
                </td>
                <td class="text-md no-border text-right">
                    PHP {{ number_format($loan->total_vat, 2) }}
                </td>
            </tr> 
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    &nbsp;
                </td>
                <td class="text-md no-border">
                    &nbsp;
                </td>
                <td class="no-border text-white">HACKED</td>
                <td class="no-border text-white">HACKED</td>
                <td class="text-md font-bold no-border whitespace-nowrap">
                    Total Amount: 
                </td>
                <td class="text-md font-bold no-border text-right">
                    PHP {{ number_format($loan->total_amount, 2) }}
                </td>
            </tr> 
        </tbody>
    </table>
    
    <div class="mt-10 bt-1 bb-1 w-100 mb-2"></div>
    <div class="bt-1 bb-1 w-100"></div>

    <table class="no-border">
        <tbody>
            <tr class="no-border">
                <td class="text-lg no-border font-bold" colspan="2">
                    {{ date('F-Y', strtotime($firstDueDate)) }} - {{ date('F-Y', strtotime($maturityDate)) }}
                </td>
                <td class="no-border"></td>
                <td class="text-lg no-border font-bold" colspan="2">
                    {{-- May 2023 - March 2024 --}}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Monthly Principal Payment:
                </td>
                <td class="text-md no-border">
                    PHP {{ number_format($monthlyAmount->principal_amount, 2) }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    {{-- Monthly Principal Payment:  --}}
                </td>
                <td class="text-md no-border text-right">
                    {{-- PHP {{ number_format(77600, 2) }} --}}
                </td>
            </tr> 
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Monthly Interest Payment:
                </td>
                <td class="text-md no-border">
                    PHP {{ number_format($monthlyAmount->interest, 2) }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    {{-- Monthly Interest Payment:  --}}
                </td>
                <td class="text-md no-border text-right">
                    {{-- PHP {{ number_format($monthlyAmount->interest, 2) }} --}}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md no-border whitespace-nowrap">
                    Monthly VAT:
                </td>
                <td class="text-md no-border">
                    PHP {{ number_format($monthlyAmount->vat, 2) }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border whitespace-nowrap">
                    {{-- Monthly VAT:  --}}
                </td>
                <td class="text-md no-border text-right">
                    {{-- PHP {{ number_format($monthlyAmount->vat, 2) }} --}}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md no-border font-bold whitespace-nowrap">
                    Total Monthly Payment:
                </td>
                <td class="text-md no-border font-bold">
                    PHP {{ number_format($monthlyAmount->principal_amount + $monthlyAmount->interest + $monthlyAmount->vat, 2) }}
                </td>
                <td class="no-border"></td>
                <td class="text-md no-border font-bold whitespace-nowrap text-white">
                    {{-- Total Monthly Payment:  --}} FOR TESTING ONLY
                </td>
                <td class="text-md no-border font-bold text-right text-white">
                    {{-- PHP {{ number_format(2400, 2) }} --}} FOR TESTING ONLY
                </td>
            </tr>
        </tbody>
    </table>

    <div class="mt-10 bt-1 bb-1 w-100 mb-2"></div>
    <div class="bt-1 bb-1 w-100"></div>

    <table>
        <thead>
            <th colspan="1" class="text-lg font-bold">Period</th>
            <th colspan="5" class="text-lg font-bold">Payments</th>
        </thead>
        <thead>
            <th class="text-lg font-bold">Date</th>
            <th class="text-lg font-bold">Principal</th>
            <th class="text-lg font-bold">Interest</th>
            <th class="text-lg font-bold">VAT</th>
            <th class="text-lg font-bold">Total Payment</th>
            <th class="text-lg font-bold">Running Balance</th>
        </thead>
        <tbody>
            @foreach ($loan->amortizationSchedules as $amortizationSchedule)
                <tr>
                    <td class="text-md text-center">
                        {{ date('d-M-y', strtotime($amortizationSchedule->due_date)) }}
                    </td>
                    <td class="text-md text-right">
                        {{ number_format($amortizationSchedule->principal_amount, 2) }}
                    </td>
                    <td class="text-md text-right">
                        {{ number_format($amortizationSchedule->interest, 2) }}
                    </td>
                    <td class="text-md text-right">
                        {{ number_format($amortizationSchedule->vat, 2) }}
                    </td>
                    <td class="text-md text-right">
                        {{ number_format($amortizationSchedule->total_payment, 2) }}
                    </td>
                    <td class="text-md text-right">
                        {{ number_format($amortizationSchedule->running_balance, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <footer>
        <table class="no-border">
            <tr class="no-border">
                <td class="no-border text-md" colspan="2">Released By:</td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="no-border text-md" colspan="2">Received By:</td>
            </tr>
            <tr class="no-border">
                <td class="no-border"></td>
                <td class="text-lg font-bold no-border">{{ companyDetails('Name') }}</td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="no-border"></td>
                <td class="text-lg font-bold no-border">{{ $loan->disclosure_received_by }}</td>
            </tr>
        </table>
    </footer>
</body>

</html>
