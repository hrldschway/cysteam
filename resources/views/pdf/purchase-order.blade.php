<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Purchase Order - {{ $purchaseOrder->name }}</title>

        <style type="text/css">
            @page {
                margin: 3em 5em;
                content: counter(page, upper-numeric);
            }
            * {
                font-family: DejaVu Sans, Verdana, Arial, sans-serif;
            }
            a {
                color: #fff;
                text-decoration: none;
            }
            table {
                font-size: x-small;
            }
            tfoot tr td {
                font-weight: bold;
                font-size: x-small;
            }
            .invoice table {
                margin: 15px;
            }
            .invoice h3 {
                margin-left: 15px;
            }

            .header h3 {
                text-align: center;
            }
            .header p {
                line-height: 0.5;
                font-weight: bold;
            }
            .header .logo {
                width: 30%;
            }
            .header .logo img {
                align: left;
                width: 100;
            }
            .header .info {
                align: right;
                width: 75%;
            }
            .purchaseOrderItems table {
                width: 100%;
                text-align: center;
                margin-top: 20px;
            }
            .purchaseOrderItems table, .purchaseOrderItems th, .purchaseOrderItems td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .signers {
                margin-top: 5em;
            }
            .company-person {
                text-align: center;
                line-height: 0.5;
            }
            .company-person .signer {
                text-decoration: underline;
            }
            #footer { 
                position: fixed;
                top: 92%;
                left: 54%;
                height: 1em;
                transform: translate(-50%, -50%);
            }
            #footer .page {
                font-size: x-small;
            }
            #footer .page:after {
                content: " " counter(page); 
            }

        </style>

    </head>
    <body>
        <div class="header">
            <table width="100%">
                @if($companyLogo)
                    <tr class="logo">
                        <img src="{{ $companyLogo->content }}"/>
                    </tr>
                @endif
                <tr class="info">
                    <span>PURCHASE ORDER</span>
                </tr>
            </table>
            <table width="100%">
                <tr>
                    <td class="logo">
                        <img src="{{ env("COMPANY_LOGO_PO") }}"/>
                    </td>
                    <td class="info">
                        <h2>{{ env('COMPANY') }}</h2>
                        <p>{{ env('COMPANY_ADDRESS') }}</p>
                        <p>Tel. No.: {{ env('COMPANY_TELEPHONE_NUMBER') }}</p>
                        <p>Mobile No.: {{ env('COMPANY_CELLPHONE_NUMBER') }}</p>
                        <p>Email Address: {{ env('COMPANY_EMAIL') }}</p>
                    </td>
                </tr>
                <tr>
                    <h3>PURCHASE ORDER</h3>
                </tr>
            </table>
            <table>
                <tr>
                    <td>
                        <p style="display: inline;">P.O Number: </p><span>{{ $purchaseOrder->purchase_order_no }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="display: inline;">Date: </p>
                        <span>{{ date('F j, Y', strtotime($purchaseOrder->updated_at)) }}</span>
                    </td>
                </tr>
            </table>
            <table>
                <tr>
                    <td>
                        <p style="display: inline;">Terms: </p>
                        <span>{{ $purchaseOrder->supplier->terms }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="display: inline;">Supplier: </p>
                        <span>{{ $purchaseOrder->supplier->name }}</span>
                    </td>
                </tr>
            </table>
        </div>
        <div class="purchaseOrderItems">
            <table>
                <thead>
                    <tr>
                        <th>Quantity</th>
                        <th>UOM</th>
                        <th>Description</th>
                        <th>Unit Price</th>
                        <th>Discount Rate</th>
                        <th>Discount</th>
                        <th>Discounted Price</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                        <tr>
                            <td>{{ $purchaseOrderItem->quantity }}</td>
                            <td>{{ $purchaseOrderItem->item->unit_of_measurement }}</td>
                            <td>{{ $purchaseOrderItem->item->name }}</td>
                            <td>&#8369;{{ number_format($purchaseOrderItem->price / $purchaseOrderItem->quantity, 2) }}</td>
                            <td>{{ $purchaseOrderItem->discount_rate }}%</td>
                            <td>{{ $purchaseOrderItem->discount }}</td>
                            <td>&#8369;{{ number_format($purchaseOrderItem->discounted_price, 2) }}</td>
                            <td class="text-align: right">&#8369;{{ number_format($purchaseOrderItem->price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <span style="float: right; font-size: x-small">
                <strong>Total: </strong>&#8369;{{ number_format($purchaseOrder->purchaseOrderItems->sum('price'), 2) }}
            </span>
        </div>

        <div class="signers">
            <table width="100%">
                <tr>
                    <td align="left" style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Prepared By: {{ env('COMPANY_PERSONNEL_1') }}<p>
                            <p class="position">{{ env('COMPANY_POSITION_1') }}<p>
                        </div>
                    </td>
                    <td align="right" style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Checked By: {{ env('COMPANY_PERSONNEL_2') }}<p>
                            <p class="position">{{ env('COMPANY_POSITION_2') }}<p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td align="left" style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Requested By: {{ env('COMPANY_PERSONNEL_3') }}<p>
                            <p class="position">{{ env('COMPANY_POSITION_3') }}<p>
                        </div>
                    </td>
                    <td align="right" style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Approved By: {{ env('COMPANY_PERSONNEL_4') }}<p>
                            <p class="position">{{ env('COMPANY_POSITION_4') }}<p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div id="footer">
            <span class="page">Page</span>
        </div>
    </body>
</html>