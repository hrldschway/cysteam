<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
    <title>
        {{ $companyName }} - CHARGE SALES INVOICE
    </title>
    <style>
        @page {
            margin-top: 15px;
            margin-left: 25px;
            margin-right: 40px;
            margin-bottom: 0px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif, Helvetica, 'sans-serif';
        }

        body {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif, Helvetica, 'sans-serif';
        }

        table,
        td,
        th {
            border: 1px solid #000;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif, Helvetica, 'sans-serif';
            font-size: .7rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        tr.list_row>td {
            background-color: #EDF2F7;
            border-bottom: 1px dotted #8B7958;
            padding: 3px;
        }

        .vertical-align {
            position: relative;
            top: 50%;
            -webkit-transform: translateY(-50%);
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
        }

        .border {
            border: 1px solid #000;
        }

        .border-top {
            border-top: 1px solid #000;
        }

        .border-right {
            border-right: 1px solid #000;
        }

        .border-left {
            border-left: 1px solid #000;
        }

        .border-bottom {
            border-bottom: 1px solid #000;
        }

        .no-border {
            border: 0;
        }

        .no-left-border {
            border-left: 0;
        }

        .no-right-border {
            border-right: 0;
        }

        .no-bottom-border {
            border-bottom: 0;
        }

        .no-top-border {
            border-top: 0;
        }

        .no-horizontal-border {
            border-top: 0;
            border-bottom: 0;
        }

        .no-vertical-border {
            border-right: 0;
            border-left: 0;
        }

        .receipt-entry-inventory-row {
            border: 0;
        }

        .purchase-order-info-label {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .print-date-time {
            background-color: #EDF2F7;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .bold {
            font-weight: bold;
        }

        .input-label {
            font-size: 13px;
            line-height: 22px;
        }

        .input-value {
            font-size: 11px;
            line-height: 22px;
        }

        .item-header {
            font-size: 1.1rem;
            line-height: 22px;
        }

        .item-value {
            font-size: 11px;
            line-height: 22px;
			padding-right:15px;
        }

        .arial {
            font-family: Arial, Helvetica, 'sans-serif';
        }

        #company-name {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.85rem;
        }
    </style>
</head>

<body>
