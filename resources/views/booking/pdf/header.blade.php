<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
    <title>
        @if($booking->booking_module == 'Quotation')
            Quotation for {{ $customerName }}
        @else
            Booking for {{ $customerName }}
        @endif
    </title>
    <style>
        table,
        td,
        th {
            border: 1px solid #000;
            font-size: .90em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        tr.list-header>th {
            background-color: #EDF2F7;
        }

        tr.list_row>td {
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

        .booking-info-label {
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
    </style>
</head>

<body>