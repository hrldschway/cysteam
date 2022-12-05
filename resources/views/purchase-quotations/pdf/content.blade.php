<table class="no-border" style="margin-top: 40px;">
    <tr>
        <td class="text-center no-border" style="width: 25%; height: 5%;">
            <img class="text-center" src="{{ $companyLogo }}" style="width: 90%; height: 5%; margin: auto;">
        </td>
        <td class="no-border text-right" style="width: 75%; height: 5%; background-color: rgb(238, 236, 236)">
            <div style="font-size: 20px; padding-right: 80px; font-weight: 800">
                FOR QUOTATION
            </div>
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 10px">
    <tr>
        <td class="no-border">
            {{ $companyAddress }}
        </td>
    </tr>
    <tr>
        <td class="no-border">
            {{ $companyProvince }}
        </td>
        <td class="text-center" style="background-color: rgb(225, 225, 225)">
            DATE
        </td>
    </tr>
    <tr>
        <td class="no-border">
            Phone: {{ $companyPhone }}
        </td>
        <td class="text-center">
            {{ Carbon\Carbon::today()->format('M-d-Y') }}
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
        <td class="no-border" style="width: 50%; background-color: rgb(225, 225, 225)">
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
            APPROVED BY:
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
