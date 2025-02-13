<table class="no-border" style="margin-top: 40px;">
    <tr>
        <td class="text-center no-border" style="width: 20%; height: 5%;">
            <div style="
                width: 150px; 
                height: 80px; 
                margin-right: 10px;
                background-image: url('data:image/jpeg;base64,{{ $companyLogo }}'); 
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat;"></div>
        </td>
        <td class="no-border text-right" style="width: 80%; height: 5%; background-color: rgb(238, 236, 236)">
            <div style="font-size: 20px; padding-right: 80px; font-weight: 800">
                FOR QUOTATION
            </div>
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 10px">
    <tr>
        <td class="no-border" style="width: 70%">
            {{ $companyAddress }}
        </td>
        <td>
            Control No.: {{ $purchaseQuotation->control_number }}
        </td>
    </tr>
    <tr>
        <td class="no-border">
            {{ $companyProvince }}
        </td>
        <td class="text-left">
            Date: {{ Carbon\Carbon::today()->format('F j, Y') }}
        </td>
    </tr>
    <tr>
        <td class="no-border">
            Phone: {{ $companyPhone }}
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>
    <tr>
        <td class="no-border">
            Email: {{ $companyEmail }}
        </td>
        <td class="no-border top-border">
            &nbsp;
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 50px;">
    <tr>
        <td class="no-border">
            SUPPLIER
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 50%; text-transform: uppercase;">
            {{ $supplierName }}
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 75px;">
    <tr class="text-right">
        <td class="no-border" style="width: 60%">
            &nbsp;
        </td>
        <td class="text-left no-border" style="width: 40%">
            <span style="text-transform: uppercase">
                Approved By:&nbsp;&nbsp;{{ companyPurchaseOrderDetails('APPROVED_BY') }}
            </span>
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 15px;">
    <tr class="text-right">
        <td class="no-border" style="width: 75%">
            &nbsp;
        </td>
        <td class="text-center no-border" style="width: 25%; text-transform: uppercase">
            {{ $approvedByName }}
        </td>
    </tr>
    <tr class="text-right">
        <td class="no-border" style="width: 75%">
            &nbsp;
        </td>
        <td class="text-center no-border" style="width: 25%; text-transform: uppercase">
            {{ $approverPosition }}
        </td>
    </tr>
</table>

<table style="font-size: 10pt; margin-top: 40px;">
    <thead>
        <tr class="list-header">
            <th class="text-center">
                Item #
            </th>
            <th class="text-center">
                Description
            </th>
            <th class="text-center">
                QTY
            </th>
            <th class="text-center">
                Unit
            </th>
            <th class="text-center">
                Unit Price
            </th>
            <th class="text-center">
                Amount
            </th>
        </tr>
    </thead>

    <tbody>
        @foreach ($purchaseQuotationItems as $purchaseQuotationItem)
            <tr class="list_row">
                <td class="text-center">
                    {{ $purchaseQuotationItem->item->id }}
                </td>
                <td class="text-center">
                    {{ $purchaseQuotationItem->item->name }}
                </td>
                <td class="text-center">
                    {{ $purchaseQuotationItem->quantity }}
                </td>
                <td class="text-center">
                    {{ object_get($purchaseQuotationItem->size, 'name', 'PIECE') }}
                </td>
                <td class="text-center">
                    &nbsp;
                </td>
                <td class="text-center">
                    &nbsp;
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
