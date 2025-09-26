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

        .text-start {
            text-align: left;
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

        .mt-60 {
            margin-top: 60px;
        }

        .mt-10 {
            margin-top: 10px;
        }

        .mt-6 {
            margin-top: 6px;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .mb-8 {
            margin-bottom: 8px;
        }

        .mb-30 {
            margin-bottom: 30px;
        }

        .mb-0 {
            margin-bottom: 0px !important;
        }

        .mb-5 {
            margin-bottom: 5px;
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

        .pb-0 {
            padding-bottom: 0px;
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

        .mt-5 {
            margin-top: 5px;
        }

        .mt-30 {
            margin-top: 30px
        }

        .0 text-md {
            margin-top: 15px;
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

        .w-25 {
            width: 25%;
        }

        .w-33 {
            width: 33.33333%;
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

        .logo {
            min-width: 100px;
            min-height: 70px;
            max-width: 100px;
            max-height: 70px;
            margin-right: 50px;
        }

        .underline-xl {
            width: 450px;
            border-bottom: 1px solid #000000;
        }

        .underline-sm {
            width: 200px;
            border-bottom: 1px solid #000000;
        }

        .underline-xs {
            width: 100%;
            border-bottom: 1px solid #000000;
        }

        .text-uppercase {
            text-transform: uppercase;
        }
    </style>
</head>
    <body>
        <div class="w-100">
            <div class="float-left">
                <img class="logo" src="{{ $receiptLogo }}" alt="company logo">
            </div>
            <div class="text-left">
                <h1 class="text-xl font-bold text-uppercase mb-0 mb-2">
                    {{ companyDetails('name') }}
                </h1>
                @if(companyDetails('address'))
                    <div>
                        <span class="text-md text-uppercase">
                            {{ companyDetails('address') }}
                        </span>
                    </div>
                @endif
                @if(companyDetails('telephone_no'))
                    <div>
                        <span class="text-md text-uppercase">
                            Tel No. {{ companyDetails('telephone_no') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
        <div class="text-center mt-20">
            <span class="text-lg font-bold">Payable Voucher</span>
        </div>
        <div class="mb-20">
            <span class="float-left">Check Number: {{ $payableVoucher->check_number }}</span>
            <span class="float-right">ID: {{ $payableVoucher->id }}</span>
        </div>
        <div class="mb-20">
            <div class="float-left">
                <div class="mb-8">
                    <span class="mb-5">Pay To: {{ $payableVoucher->partner_name }}</span>
                    <div class="underline-xl mt-6"></div>
                </div>
                <div>
                    <span class="mb-5">Bank Name: {{ $payableVoucher->bank_name }}</span>
                    <div class="underline-xl mt-6"></div>
                </div>
            </div>
            <div class="float-right text-right">
                <div class="mb-8">
                    <span class="mb-5 text-right">Date: {{ date('F j, Y', strtotime($payableVoucher->date)) }}</span>
                    <div class="underline-sm mt-6"></div>
                </div>
                <div>
                    <span class="mb-5 text-right">Reference: {{ $payableVoucher->reference }}</span>
                    <div class="underline-sm mt-6"></div>
                </div>
            </div>
        </div>
        <table class="mt-60">
            <thead>
                <th class="no-border text-start p-5 pb-0 text-md">Particulars</th>
            </thead>
            <tbody>
                <td class="no-border p-5 text-md">{{ $payableVoucher->particulars }}</td>
            </tbody>
        </table>
        <table class="mt-10">
            <thead>
                <th class="text-md">Account ID</th>
                <th class="text-md">Account Name</th>
                <th class="text-md text-right">Debit</th>
                <th class="text-md text-right">Credit</th>
            </thead>
            <tbody>
                @foreach ($payableVoucher->payableVoucherTransactions as $payableVoucherTransaction)
                <tr>
                    @if(config('modules.accounting'))
                        <td class="text-md">
                            {{ $payableVoucherTransaction->chartOfAccount->code ?? '' }}
                        </td>
                        <td class="text-md">
                            {{ $payableVoucherTransaction->chartOfAccount->name ?? '' }}
                        </td>
                    @else
                        <td class="text-md">{{ $payableVoucherTransaction->account_id ?? '' }}</td>
                        <td class="text-md">{{ $payableVoucherTransaction->account_name ?? '' }}</td>
                    @endif
                    <td class="text-md text-right">{{ number_format($payableVoucherTransaction->debit, 2) }}</td>
                    <td class="text-md text-right">{{ number_format($payableVoucherTransaction->credit, 2) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" class="text-md text-right">Total</td>
                    <td class="text-md text-right">{{ number_format($payableVoucher->total_debit, 2) }}</td>
                    <td class="text-md text-right">{{ number_format($payableVoucher->total_credit, 2) }}</td>
                </tr>
            </tbody>
        </table>
        <table class="mt-10">
            <tbody>
                <tr class="no-border">
                    <td class="no-border text-md p-5">Prepared by:</td>
                    <td class="no-border text-md p-5">Reviewed by:</td>
                    <td class="no-border text-md p-5">Approved by:</td>
                    <td class="no-border text-md p-5">Noted by:</td>
                </tr>
                <tr class="no-border">
                    @php
                        function getName($id)
                        {
                            $user = App\Models\User::find($id);

                            if ($user) {
                                return $user->name;
                            }

                            return '';
                        }
                    @endphp
                    <td class="no-border text-md p-5 text-center w-25">
                        <div class=" underline-xs"></div>
                        <span class="mt-5 text-uppercase">
                            {{ getName($payableVoucher->prepared_by) }}
                        </span>
                    </td>
                    <td class="no-border text-md p-5 text-center w-25">
                        <div class=" underline-xs"></div>
                        <span class="mt-5 text-uppercase">
                            {{ getName($payableVoucher->reviewed_by) }}
                        </span>
                    </td>
                    <td class="no-border text-md p-5 text-center w-25">
                        <div class="underline-xs"></div>
                        <span class="mt-5 text-uppercase">
                            {{ getName($payableVoucher->approved_by) }}
                        </span>
                    </td>
                    <td class="no-border text-md p-5 w-25">
                        <span class="mb-2">{{ $payableVoucher->remarks ?? '' }}</span>
                        <div class="mt-10 underline-xs mt-5"></div>
                    </td>
                </tr>
                <tr class="no-border">
                    <td colspan="4" class="no-border">&nbsp;</td>
                </tr>
            </tbody>
        </table>
        <table class="mt-10">
            <tbody>
                <tr class="no-border">
                    <td colspan="3" class="no-border text-md p-5">Received by:</td>
                </tr>
                <tr class="no-border">
                    <td class="no-border text-md text-center w-33 p-5">
                        <div class="underline-xs"></div>
                        <span class="mt-10">
                            Payee/Company
                        </span>
                    </td>
                    <td class="no-border text-md text-center w-33 p-5">
                        <div class="underline-xs"></div>
                        <span class="mt-10">
                            Date
                        </span>
                    </td>
                    <td class="no-border text-md text-center w-33 p-5">
                        <div class="underline-xs"></div>
                        <span class="mt-10">
                            Signature Over Printed Name
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
