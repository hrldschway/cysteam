<!DOCTYPE html>
<html>

<head>
    <title>
        CASH RECEIPT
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

        .mt-30 {
            margin-top: 30px;
        }

        .mt-40 {
            margin-top: 40px;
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

        .w-200 {
            width: 200px;
        }

        .w-400 {
            width: 400px;
        }

        .w-450 {
            width: 450px;
        }

        .w-500 {
            width: 500px;
        }

        .w-600 {
            width: 600px;
        }

    </style>
</head>

<body>
    <div class="w-100 text-center" style="line-height: 12px">
        <h1 class="text-xl font-bold">CASH RECEIPT</h1>
    </div>
    <table class="no-border mt-20">
        <tbody>
            <tr class="no-border">
                <td class="text-md font-normal text-left no-border">
                    Date: {{ date('F j, Y') }}
                </td>
                <td class="text-md font-normal text-center no-border">
                    Time: {{ date('h:i A') }}
                </td>
                <td class="text-md font-normal text-right no-border">
                    Receipt Number: 0001
                </td>
            </tr>
        </tbody>
    </table>
    <table class="no-border mt-20">
        <tbody>
            <tr class="no-border">
                <td class="text-md font-normal text-left no-border">
                    Loan Number:&nbsp; <span class="font-bold">{{ $loan->loan_number }}</span>
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md font-normal text-left no-border">
                    Customer Name:&nbsp; <span class="font-bold">{{ $loan->borrower->name }}</span>
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md font-normal text-left no-border">
                    @php
                        // dd($loan->id);
                        $amountPaid = App\Models\Payment::whereHas('collectionTransaction', function ($query) {
                            $query->where('loan_id', 30);
                        })->sum('amount');
                    @endphp
                    Amount Paid:&nbsp; <span class="font-bold">{{ convertNumberToWords($amountPaid) }} (P{{ number_format($amountPaid, 2) }})</span>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="mt-20 w-100 text-center">
        <span class="text-lg font-bold">PAYMENT DETAILS</span>
    </div>
    <table class="no-border" style="margin-top: 8px">
        <thead>
            <th class="no-border"></th>
            <th class="text-md font-bold text-center no-border">Loan Amount</th>
            <th class="text-md font-bold text-center no-border">Amount Due</th>
            <th class="text-md font-bold text-center no-border">Amount Paid</th>
            <th class="text-md font-bold text-right no-border">Loan Balance</th>
        </thead>
        <tbody>
            <tr class="no-border">
                <td class="text-md text-left no-border">
                    Principal
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format($loan->amount, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(3000, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(3000, 2) }}
                </td>
                <td class="text-md text-right no-border">
                    {{ number_format(27000, 2) }}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md text-left no-border">
                    Interest
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(6000, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(600, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(600, 2) }}
                </td>
                <td class="text-md text-right no-border">
                    {{ number_format(5400, 2) }}
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md text-left no-border">
                    Penalty
                </td>
                <td class="text-md text-center no-border">
                    -
                </td>
                <td class="text-md text-center no-border">
                    -
                </td>
                <td class="text-md text-center no-border">
                    -
                </td>
                <td class="text-md text-right no-border">
                    -
                </td>
            </tr>
            <tr class="no-border">
                <td class="text-md text-left no-border">
                    VAT
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(720, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(72, 2) }}
                </td>
                <td class="text-md text-center no-border">
                    {{ number_format(72, 2) }}
                </td>
                <td class="text-md text-right no-border">
                    {{ number_format(648, 2) }}
                </td>
            </tr>
        </tbody>
    </table>
    <div class="mt-20" style="border-bottom: 1px dashed #000; margin-bottom: 20px"></div>
    <span class="text-lg font-bold" style="margin-top: 20px">Transaction Type</span>
    <table class="no-border">
        <tbody>
            <tr class="no-border">
                <td class="text-md font-normal text-center no-border" style="width: 33.33%">
                    Over the counter
                </td>
                <td class="text-md font-normal text-center no-border" style="width: 33.33%">
                    Check
                </td>
                <td class="text-md font-normal text-center no-border" style="width: 33.33%">
                    ATM
                </td>
            </tr>
        </tbody>
    </table>
    <div class="mt-40">
        <div>
            <span class="float-left">Certified Correct:&nbsp;</span>
            <span class="float-left text-underline w-200">&nbsp;</span>
            <span class="float-right text-underline w-200">&nbsp;</span>
            <span class="float-right">Received By:&nbsp;</span>
        </div>
    </div>
</body>

</html>
