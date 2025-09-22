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
                @if($booking->booking_module == 'Quotation')
                    QUOTATION OVERVIEW
                @else
                    BOOKING OVERVIEW
                @endif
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
            Control No.: 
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
            CUSTOMER
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>

    <tr>
        <td class="no-border" style="width: 50%; text-transform: uppercase;">
            {{ $customerName }}
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>

    @if($customerAddress)
    <tr>
        <td class="no-border fs-sm" style="width: 50%;">
            {{ $customerAddress }}
        </td>
        <td class="no-border">
            &nbsp;
        </td>
    </tr>
    @endif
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
                Discount
            </th>
            <th class="text-center">
                Total Price
            </th>
        </tr>
    </thead>

    <tbody>
        @foreach ($bookingItems as $bookingItem)
            @foreach ($bookingItem->sizes as $size)
                <tr class="list_row">
                    <td class="text-center">
                        {{ $bookingItem->item->id }}
                    </td>
                    <td class="text-center">
                        {{ $bookingItem->item->name }}
                    </td>
                    <td class="text-center">
                        {{ round($size->pivot->total, 3) }}
                    </td>
                    <td class="text-center">
                        {{ $size->unit_of_measurement }}
                    </td>
                    <td class="text-center">
                        {{ number_format($bookingItem->price_with_tax * $size->quantity, 2) }}
                    </td>
                    <td class="text-center">
                        @if($bookingItem->discount > 0)
                            @if($bookingItem->is_discount_percentage)
                                {{ formattedNumber($bookingItem->discount, 2) }}%
                            @else
                                {{ formattedNumber($bookingItem->discount 
                                    * $size->total_quantity 
                                    ?? 0, 2) }}
                            @endif
                        @endif
                    </td>
                    <td class="text-center">
                        {{ number_format(($bookingItem->price_with_tax * (100 - $bookingItem->discount_rate) / 100) * $size->total_quantity ?? 0, 2) }}
                    </td>
                </tr>
            @endforeach

            @if($bookingItem->quantity_by_piece)
                <tr class="list_row">
                    <td class="text-center">
                        {{ $bookingItem->item->id }}
                    </td>
                    <td class="text-center">
                        {{ $bookingItem->item->name }}
                    </td>
                    <td class="text-center">
                        {{ formattedNumber($bookingItem->quantity_by_piece, 3) }}
                    </td>
                    <td class="text-center">
                        {{ App\Enums\UnitOfMeasurement::PIECE() }}
                    </td>
                    <td class="text-center">
                        {{ number_format($bookingItem->price_with_tax ?? 0, 2) }}
                    </td>
                    <td class="text-center">
                        @if($bookingItem->discount > 0)
                            @if($bookingItem->is_discount_percentage)
                                {{ formattedNumber($bookingItem->discount, 2) }}%
                            @else
                                {{ formattedNumber($bookingItem->discount * $bookingItem->quantity_by_piece ?? 0, 2) }}
                            @endif
                        @endif
                    </td>
                    <td class="text-center">
                        {{ number_format(($bookingItem->price_with_tax * (100 - $bookingItem->discount_rate) / 100) * $bookingItem->quantity_by_piece ?? 0, 2) }}
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>

<table class="no-border" style="margin-top: 30px;">
    <tr>
        <td class="no-border" style="width: 70%;">
            &nbsp;
        </td>
        <td style="width: 30%;">
            <table style="font-size: 10pt;">
                <tr>
                    <td class="text-left booking-info-label">
                        Sales Discount:
                    </td>
                    <td class="text-right">
                        {{ number_format($booking->sales_discount_amount ?? 0, 2) }}
                    </td>
                </tr>
                <tr>
                    <td class="text-left booking-info-label">
                        Item Discount:
                    </td>
                    <td class="text-right">
                        {{ number_format($booking->item_discount_amount ?? 0, 2) }}
                    </td>
                </tr>
                <tr>
                    <td class="text-left booking-info-label">
                        <strong>Total:</strong>
                    </td>
                    <td class="text-right">
                        <strong>{{ number_format($booking->total_payment ?? 0, 2) }}</strong>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div class="mt-20" style="margin-top: 60px">
    <table class="w-100 text-center no-border">
        <tr class="no-border">
            <td class="w-25 px-5 no-border">
                <div class="d-flex flex-col">
                    <span class="fs-lg text-white" style="color: #fff !important">
                        {{ companyDetails('name') }}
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
                    <span class="fs-lg text-white" style="color: #fff !important">
                        {{ companyDetails('name') ?? '' }}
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