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
            .header {
                width: 100%;
                background-color: #0070c0;
                color: #ffffff;
            }
            .header hr {
                height: 5px;
                background: #ffffff;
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
                text-align: left;
                padding-top: 5px;
                padding-left: 5px;
                width: 100;
            }
            .header .text {
                text-align: right;
                padding-right: 7%;
                width: 75%;
            }
            .header .info {
                align: right;
                width: 75%;
            }
            .header span {
                font-weight: bold;
                line-height: .8;
            }
            .header .left {
                width: 60%;
            }
            .header .right {
                width: 40%;
            }
            .supplier {
                width: 100%;
                margin-top: 16px;
                background-color: #e7e6e6;
                font-weight: bold;
            }
            .supplier td {
                border-bottom: 1px solid #ffffff;
            }
            .supplier .label {
                background-color: #1f4e78;
                color: #ffffff;
            }
            .supplier .value {
                font-weight: normal;
            }
            .purchaseOrderItems table {
                width: 100%;
                text-align: center;
                margin-top: 20px;
            }
            .purchaseOrderItems table, .purchaseOrderItems th, .purchaseOrderItems td {
                border: 1px solid #ffffff;
                border-collapse: collapse;
            }
            .purchaseOrderItems th {
                background-color: #1f4e78;
                color: #ffffff;
            }
            .purchaseOrderItems td {
                background-color: #e7e6e6;
            }
            .purchaseOrderItems .total-price {
                font-size: 1.3em;
                background: #87ceeb;
                text-align: right; 
                padding-right: 8px;
            }
            #notes {
                width: 50%;
            }
            #notes th {
                background: #e7e6e6;
            }
            #notes td {
                height: 100px;
            }
            #notest, #notes th, #notes td {
                border: 1px solid #e7e6e6;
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
            #notice {
                width: 100%;
                text-align: center;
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
                <tr>
                    <td class="logo">
                        <img src="@if($companyLogo && $companyLogo->content){{ $companyLogo->content }}@endif">
                    </td>
                    <td class="text">
                        <h1>PURCHASE ORDER</h1>
                    </td>
                </tr>
            </table>
            <hr>
            <table width="100%">
                <tr>
                    <td class="left">
                        <span>
                            @if($companyAddress && $companyAddress->content) 
                                {{ $companyAddress->content }}
                            @endif
                        </span>
                    </td>
                    <td class="right">
                        <span>
                            Date: 
                            @if($purchaseOrder && $purchaseOrder->supplier && $purchaseOrder->supplier->updated_at) 
                                {{ date('F j, Y', strtotime($purchaseOrder->supplier->updated_at)) }}  
                            @endif
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="left">
                        <span>
                            Tel No.: @if($companyTelNo && $companyTelNo->content) 
                                {{ $companyTelNo->content }} 
                            @endif
                        </span>
                    </td>
                    <td class="right">
                        <span>
                            PO #: @if($purchaseOrder && $purchaseOrder->purchase_order_no) 
                                {{ $purchaseOrder->purchase_order_no }}
                            @endif
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="left">
                        <span>
                            Mobile No.: @if($companyMobileNo && $companyMobileNo->content) 
                                {{ $companyMobileNo->content }} 
                            @endif
                        </span>
                    </td>
                    <td class="right">
                        <span>
                            Terms: @if($purchaseOrder && $purchaseOrder->terms) 
                                {{ $purchaseOrder->terms }}
                            @endif
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="left">
                        <span>
                            Email Address: @if($companyEmailAddress && $companyEmailAddress->content) 
                                {{ $companyEmailAddress->content }} 
                            @endif
                        </span>
                    </td>
                </tr>
            </table>
        </div>
        
        <table class="supplier">
            <tr class="label">
                <td>
                    <span>Vendor:</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span>Company Name:</span>
                    <span class="value">
                        @if($purchaseOrder->supplier && $purchaseOrder->supplier->name)
                            {{ $purchaseOrder->supplier->name }}
                        @endif
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span>Address:</span>
                    <span class="value">
                        @if($purchaseOrder->supplier && $purchaseOrder->supplier->address)
                        {{ $purchaseOrder->supplier->address }}
                        @endif
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span>Phone Number:</span>
                    <span class="value">
                        @if($purchaseOrder->supplier && $purchaseOrder->supplier->contacts)
                            {{ $purchaseOrder->supplier->contacts }}
                        @endif
                    </span>
                </td>
            </tr>
        </table>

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
                            <td class="text-center">
                                {{-- {{ $purchaseOrderItem->quantity }} --}}
                                @foreach($purchaseOrderItem->sizes as $size)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $size->pivot->total }}
                                    </span>
                                @endforeach

                                @if($purchaseOrderItem->piece_quantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $purchaseOrderItem->piece_quantity }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                {{-- {{ $purchaseOrderItem->item->unit_of_measurement }} --}}
                                {{-- @foreach($purchaseOrderItem->sizes as $size)
                                    {{ $size->unit_of_measurement }}
                                @endforeach

                                @if($purchaseOrderItem->piece_quantity)
                                    {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                @endif --}}
                                @foreach($purchaseOrderItem->sizes as $size)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $size->unit_of_measurement }}
                                    </span>
                                @endforeach

                                @if($purchaseOrderItem->piece_quantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $purchaseOrderItem->item->name }}</td>
                            <td class="text-center">
                                {{-- &#8369;{{ number_format($purchaseOrderItem->price / $purchaseOrderItem->quantity, 2) }} 
                                --}}
                                @money($purchaseOrderItem->price ?? 0, 'PHP')
                            </td>
                            <td class="text-left">
                                {{-- {{ $purchaseOrderItem->discount_rate }}% --}}
                                @php
                                    $discountedPrice = $purchaseOrderItem->price;
                                    if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                                        foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                            if ($supplierItemDiscount->is_percentage) {
                                                $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                                                echo "Less $supplierItemDiscount->discount%: &nbsp; &nbsp; &nbsp; ₱" . number_format($discountedPrice, 4) ." <br>";
                                            }else{
                                                $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                echo "Less $supplierItemDiscount->discount: &nbsp; &nbsp; &nbsp; ₱"
                                                . number_format($discountedPrice, 4);
                                            }
                                        }
                                    }
                                @endphp
                            </td>
                            <td>&#8369;{{ $purchaseOrderItem->discount }}</td>
                            <td>&#8369;{{ number_format($purchaseOrderItem->discounted_price, 2) }}</td>
                            <td class="text-align: right">
                                {{-- &#8369;{{ number_format($purchaseOrderItem->price, 2) }} --}}

                                @php
                                    $discountedPrice = $purchaseOrderItem->price;
                                    foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                        if ($supplierItemDiscount->is_percentage) {
                                            $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                                        }else{
                                            $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                        }

                                        foreach ($purchaseOrderItem->supplier->supplierDiscounts as $supplierDiscount) {
                                            // $discountedPrice = $discountedPrice - ($discountedPrice * $supplierDiscount->discount);
                                            if ($supplierDiscount->is_percentage) {
                                                $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierDiscount->discount / 100));
                                            }else{
                                                $discountedPrice = $discountedPrice - $supplierDiscount->discount;
                                            }
                                        }


                                        foreach ($purchaseOrderItem->sizes as $size) {
                                            $price = $discountedPrice * $size->quantity;
                                            echo "₱" . number_format($price, 2);
                                        }

                                        if ($purchaseOrderItem->piece_quantity) {
                                            $price = $discountedPrice * $purchaseOrderItem->piece_quantity;
                                            echo "₱" . number_format($price, 2);
                                        }
                                    }
                                @endphp

                                {{-- @foreach($purchaseOrderItem->sizes as $size)
                                    @money($purchaseOrderItem->discounted_price * $size->quantity ?? 0, 'PHP')
                                @endforeach

                                @if($purchaseOrderItem->piece_quantity)
                                    @money($purchaseOrderItem->discounted_price * $purchaseOrderItem->piece_quantity , 'PHP')
                                @endif --}}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="8" class="total-price">
                            <span>
                                <strong>Total: </strong>
                                {{-- &#8369;{{ number_format($purchaseOrder->purchaseOrderItems->sum('price'), 2) }} --}}
                                @php
                                    $total = 0;
                                    foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
                                        $total += ($purchaseOrderItem->discounted_price * $purchaseOrderItem->quantity);
                                    }
                                @endphp
                                @money($total ?? 0, 'PHP')
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <table id="notes">
            <tr>
                <th>Notes and Instructions:</th>
            </tr>
            <tr>
                <td></td>
            </tr>
        </table>

        <div class="signers">
            <table width="100%">
                <tr>
                    <td style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Requested By<p>
                            @if($requestedBy && $requestedBy->content)
                                @php $requestedBy = explode(':', $requestedBy->content) @endphp
                                <p class="position">
                                    <strong>
                                        @if(array_key_exists(0, $requestedBy))
                                            {{ $requestedBy[0] }}
                                        @endif
                                    </strong>
                                <p>
                                <p class="position">
                                    @if(array_key_exists(1, $requestedBy))
                                        {{ $requestedBy[1] }}
                                    @endif
                                <p>
                            @endif
                        </div>
                    </td>
                    <td style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Prepared By<p>
                            @if($preparedBy && $preparedBy->content)
                                @php $preparedBy = explode(':', $preparedBy->content) @endphp
                                <p class="position">
                                    <strong>
                                        @if(array_key_exists(0, $preparedBy))
                                            {{ $preparedBy[0] }}
                                        @endif
                                    </strong>
                                <p>
                                <p class="position">
                                    @if(array_key_exists(1, $preparedBy))
                                        {{ $preparedBy[1] }}
                                    @endif
                                <p>
                            @endif
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Checked By<p>
                            @if($checkedBy && $checkedBy->content)
                                @php $checkedBy = explode(':', $checkedBy->content) @endphp
                                <p class="position">
                                    <strong>{{ $checkedBy[0] }}</strong>
                                <p>
                                <p class="position">
                                    {{ $checkedBy[1] }}
                                <p>
                            @endif
                        </div>
                    </td>
                    <td style="width: 50%;">
                        <div class="company-person">
                            <p class="signer">Approved By<p>
                            @if($approvedBy && $approvedBy->content)
                                @php $approvedBy = explode(':', $approvedBy->content) @endphp
                                <p class="position">
                                    <strong>{{ $approvedBy[0] }}</strong>
                                <p>
                                <p class="position">
                                    {{ $approvedBy[1] }}
                                <p>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <table id="notice">
            <tr>
                <td>
                    <span>@if($footNote && $footNote->content) 
                        {{ $footNote->content }} 
                        @endif
                    </span>
                  </td>
                {{-- <td>If you have any questions concerning this purchase order, please contact Renz Arevalo at +63 919-6553-007 or email us at a26trading@yahoo.com</td> --}}
            </tr>
        </table>

        <div id="footer">
            <span class="page">Page</span>
        </div>
    </body>
</html>