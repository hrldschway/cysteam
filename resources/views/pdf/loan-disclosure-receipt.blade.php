<!DOCTYPE html>
<html>

<head>
    <title>
        Disclosure Statement and Acknowledgement Receipt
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
            border: 0 solid black;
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

        td {
            font-weight: normal;
            font-size: 10px;
            padding: 3.7px;
        }

        .d-block {
            display: block;
        }

        .d-inline {
            display: inline;
        }

        .d-inline-block {
            display: inline-block;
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

        .receipt-info {
            font-size: 12px;
        }

        .mt-20 {
            margin-top: 70px;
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

        .text-header {
            font-size: 16px;
        }

        .mt-items {
            margin-top: 40px;
        }

        .float-right {
            float: right;
        }

        .float-left {
            float: left;
        }

        .w-300 {
            width: 300px;
        }

        .w-400 {
            width: 400px;
        }

        .w-500 {
            width: 400px;
        }

        .text-right {
            text-align: right;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .ml-20 {
            margin-left: 20px;
        }

        .font-normal {
            font: bold;
        }
    </style>
</head>

<body>
    <div class="card card-custom">
        <div class="card-body">
            <div class="col-md-12 mb-10">
                <h5 class="text-header text-center {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                    Disclosure Statement and Acknowledgement Receipt
                </h5>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <tbody>
                                <tr>
                                    <td class="text-lg">
                                        Customer Number:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->customer->id }}
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg text-right">
                                        Loan Amount:
                                    </td>
                                    <td class="text-lg text-right">
                                        PHP {{ number_format($loan->amount , 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-lg">
                                        Customer Name:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->personnel_name }}
                                    </td>
                                </tr>
                                @foreach ($loan->loanDeductions as $loanDeduction)
                                    <tr>
                                        <td class="text-lg">
                                            {{ $loanDeduction->loan_deduction_type }}
                                        </td>
                                        <td class="text-lg">
                                            PHP {{ number_format($loanDeduction->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="w-100 mt-20">
                            <span class="text-lg w-300 float-left">
                                Net Proceeds of Loan: PHP {{ number_format($loan->net_proceeds, 2) }}
                            </span>
                            <span class="text-lg w-300 float-right text-right">
                                Received By: {{ $loan->disclosure_received_by ?? $loan->borrower->customer->personnel_name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mt-items">
        <div class="card-body">
            <div class="col-md-12 mb-10">
                <h5 class="text-header text-center {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                    Disclosure Statement and Acknowledgement Receipt
                </h5>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <tbody>
                                <tr>
                                    <td class="text-lg">
                                        Customer Number:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->customer->id }}
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg text-right">
                                        Loan Amount:
                                    </td>
                                    <td class="text-lg text-right">
                                        PHP {{ number_format($loan->amount , 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-lg">
                                        Customer Name:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->personnel_name }}
                                    </td>
                                </tr>
                                @foreach ($loan->loanDeductions as $loanDeduction)
                                    <tr>
                                        <td class="text-lg">
                                            {{ $loanDeduction->loan_deduction_type }}
                                        </td>
                                        <td class="text-lg">
                                            PHP {{ number_format($loanDeduction->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="w-100 mt-20">
                            <span class="text-lg w-300 float-left">
                                Net Proceeds of Loan: PHP {{ number_format($loan->net_proceeds, 2) }}
                            </span>
                            <span class="text-lg w-300 float-right text-right">
                                Received By: {{ $loan->disclosure_received_by ?? $loan->borrower->customer->personnel_name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mt-items">
        <div class="card-body">
            <div class="col-md-12 mb-10">
                <h5 class="text-header text-center {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                    Disclosure Statement and Acknowledgement Receipt
                </h5>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <tbody>
                                <tr>
                                    <td class="text-lg">
                                        Customer Number:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->customer->id }}
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg">
                                    </td>
                                    <td class="text-lg text-right">
                                        Loan Amount:
                                    </td>
                                    <td class="text-lg text-right">
                                        PHP {{ number_format($loan->amount , 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-lg">
                                        Customer Name:
                                    </td>
                                    <td class="text-lg">
                                        {{ $loan->borrower->personnel_name }}
                                    </td>
                                </tr>
                                @foreach ($loan->loanDeductions as $loanDeduction)
                                    <tr>
                                        <td class="text-lg">
                                            {{ $loanDeduction->loan_deduction_type }}
                                        </td>
                                        <td class="text-lg">
                                            PHP {{ number_format($loanDeduction->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="w-100 mt-20">
                            <span class="text-lg w-300 float-left">
                                Net Proceeds of Loan: PHP {{ number_format($loan->net_proceeds, 2) }}
                            </span>
                            <span class="text-lg w-300 float-right text-right">
                                Received By: {{ $loan->disclosure_received_by ?? $loan->borrower->customer->personnel_name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
