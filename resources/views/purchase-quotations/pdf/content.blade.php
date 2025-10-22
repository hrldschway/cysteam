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

<table class="no-border" style="margin-top: 30px;">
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

    <tr>
        <td class="no-border fs-sm" style="width: 50%;">
            {{ $supplierAddress }}
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>
</table>

<table style="font-size: 10pt; margin-top: 30px;">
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
                <td class="text-right">
                    @if($isDisplayPrice)
                        {{ number_format($purchaseQuotationItem->unit_price, 2) }}
                    @endif
                </td>
                <td class="text-right">
                    @if($isDisplayPrice)
                        {{ number_format($purchaseQuotationItem->amount, 2) }}
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@if($isDisplayPrice)
    <table class="no-border" style="margin-top: 30px;">
        <tr>
            <td class="no-border" style="width: 70%;">
                &nbsp;
            </td>
            <td style="width: 30%;">
                <table style="font-size: 10pt;">
                    <tr>
                        <td class="text-right booking-info-label">
                            <strong>Total:</strong>
                        </td>
                        <td class="text-right">
                            <strong>{{ number_format($purchaseQuotationItems->sum('amount'), 2) }}</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endif

<div class="mt-20" style="margin-top: 60px">
    <table class="w-100 text-center no-border">
        <tr class="no-border">
            <td class="w-25 px-5 no-border">
                <div class="d-flex flex-col">
                    <span class="fs-lg">
                        {{ companyPurchaseOrderDetails('REQUESTED_BY') }}
                    </span>
                    <div class="border-b my-5"></div>
                    <span class="font-weight-bold fs-lg">
                        Prepared By
                    </span>
                </div>
            </td>
            <td class="no-border w-25"></td>
            <td class="no-border w-25"></td>
            <td class="w-25 px-5 no-border">
                <div class="d-flex flex-col">
                    <span class="fs-lg">
                        {{ companyPurchaseOrderDetails('APPROVED_BY') }}
                    </span>
                    <div class="border-b my-5"></div>
                    <span class="font-weight-bold fs-lg">
                        Approved By
                    </span>
                </div>
            </td>
        </tr>
    </table>
</div>

<style>
    .no-border {
        border: 0;
    }

    .border-b {
        border-bottom: 1px solid #000
    }

    .px-5 {
        padding-left: 10px;
        padding-right: 10px;
    }

    .my-5 {
        margin-top: 4px;
        margin-bottom: 1px;
    }

    .w-25 {
        width: 25%;
    }

    .fs-lg {
        font-size: 14px !important;
    }

    .fs-sm {
        font-size: 11px;
    }
</style>
