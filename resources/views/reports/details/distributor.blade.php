<!--begin::Card-->
<div class="card card-custom" style="position: relative;">
    @if ($cart->state == App\Enums\CartState::VOID)
        <div class="d-flex flex-column" style="position: absolute; top: 100px; right: 20px; z-index: 1000; 
                        transform: rotate(-15deg);">
            <div>
                <div style="
                            background-color: transparent; color: #dc3545; 
                            border: 3px solid #dc3545; border-radius: 8px;
                            padding: 5px 15px; font-weight: bold; font-size: 18px;
                            text-align: center; letter-spacing: 2px; box-shadow: 0 4px 8px rgba(0,0,0,0.3);
                            font-family: 'Arial Black', Arial, sans-serif;">
                    CANCELLED
                </div>
            </div>
            
            @php
                $collectionTransaction = App\Models\CollectionTransaction::where('cancelled_cart_id', $cart->id)->first();
                $user = $collectionTransaction->cancelTransaction->user ?? null;
            @endphp
            @if($user)
                <span class="mt-3">
                    <a href="{{ route('users.show', $user->id) }}" style="color: #ee1a30;">Cancelled by: {{ $user->name }}</a>
                </span>
            @endif
        </div>
    @endif
    <div class="card-body">
        <!-- begin: Invoice-->
        <div class="d-flex align-items-center justify-content-between">
            @if (env('RECEIPT_MID_LOGO'))
                <div class="col-xl-4">
                    <h1 class="text-left {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                        {{ companyDetails('NAME') }}</h1>
                </div>
                <div class="col-xl-4 d-flex justify-content-center">
                    @if ($receiptLogo)
                        <img src="{{ $receiptLogo }}" style="height: 100px; width: auto">
                    @endif
                </div>
            @else
                <div class="col-xl-4">
                    @if ($receiptLogo)
                        <img src="{{ $receiptLogo }}" style="height: 100px; width: auto">
                    @endif
                </div>
                <div class="col-xl-4">
                    <h1 class="text-center {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}" style="letter-spacing: 2px">
                        {{ companyDetails('NAME') }}</h1>
                </div>
            @endif

            <div class="col-xl-4">
                @if ($cart->si_number)
                    <span class="text-left font-weight-bold whitespace-no-wrap" style="font-size: 1.4rem">
                        SI No.:
                        <span class="text-danger">
                            {{ $cart->si_number }}
                        </span>
                    </span>
                    <br />
                    <span class="text-left {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }} whitespace-no-wrap" style="font-size: 1.4rem">
                        SI Date:
                    @elseif ($cart->dr_number)
                        <span class="text-left font-weight-bold whitespace-no-wrap" style="font-size: 1.4rem">
                            DR No.:
                            <span class="text-danger whitespace-no-wrap">
                                {{ $cart->dr_number }}
                            </span>
                        </span>
                        <br />
                        <span class="text-left  {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }} whitespace-no-wrap" style="font-size: 1.4rem">
                            DR Date:
                        @else
                            <span class="text-left {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }} whitespace-no-wrap" style="font-size: 1.4rem">
                                Receipt Date:
                @endif

                @if ($cart->receipt_date)
                    {{ Carbon\Carbon::parse($cart->receipt_date)->format('F j, Y') }} </span>
                @else
                    {{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }} </span>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-around mt-5">
            <div class="border border-dark rounded-md p-5 mr-2 d-flex flex-col align-items-start"
                style="height: 8rem; width: 50rem;">
                <span class="font-weight-bold text-xl">
                    OFFICE ADDRESS:
                </span>
                <p class="text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                    {{ companyDetails('ADDRESS') }}
                </p>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2"
                style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-4 text-left text-dark text-lg">Ship to:</span>
                    <span class="col-8 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        @if($cart->customer)
                            @if ($cart->ship_to)
                                {{ $cart->ship_to }}
                            @else
                                {{ object_get($cart->customer, 'company', null) }}
                            @endIf
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-4 text-left text-dark whitespace-no-wrap text-lg">Shipping Method:</span>
                    <span class="col-8 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        {{ object_get($cart, 'shipping_method', null) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-4 text-left text-dark text-lg">
                        Remarks:
                    </span>
                    <span class="col-8 text-left ml-10 text-lg  {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        {{ $cart->remarks }}
                    </span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-around mt-4">
            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-2 mr-2"
                style="height: 8rem; width: 50rem">
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">
                        Sold to:
                    </span>
                    <span class="col-9 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        <span class="text-md font-weight-bolder">
                            @if ($cart->customer)
                                @isset($cart->customer->company)
                                    {{ $cart->customer->company }}
                                @else
                                    {{ $cart->customer->name }}
                                @endisset
                            @endif
                        </span>
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-left text-dark text-lg text-nowrap">Date and Time:</span>
                    <span class="col-9 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        {{ date('F j, Y h:i:s A', strtotime($receipt->receipt_date)) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">
                        TIN:
                    </span>
                    <span class="col-9 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        @if($cart->customer)
                            {{ object_get($cart->customer, 'tin', null) }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-nowrap text-lg">
                        Billing Address:
                    </span>
                    <span class="col-9 text-left ml-10 text-lg line-height-sm {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        @if($cart->customer)
                            {{ object_get($cart->customer, 'street', null) }}
                            @if ($cart->customer && isset($cart->customer->barangay))
                                {{ object_get($cart->customer->barangay, 'name', null) }}
                                {{ object_get($cart->customer->municipality, 'name', null) }}
                            @endif
                        @endif
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-2 ml-2"
                style="height: 8rem; width: 50rem">
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">
                        PO No.:
                    </span>
                    <span class="col-9 text-left ml-10 {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        {{ $cart->po_number }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">
                        Bill Terms:
                    </span>
                    <span class="col-9 text-left ml-10 {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        @if ($cart->customer)
                            {{ $cart->customer->payment_terms }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">
                        Due Date:
                    </span>
                    <span class="col-9 text-left ml-10 {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                        @if ($cart->due_date_at)
                            {{ Carbon\Carbon::parse($cart->due_date_at)->format('F j, Y') }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">
                        Salesperson:
                    </span>
                    @if ($cart->salesperson)
                        <span class="col-9 text-left ml-10 text-lg {{ ENV('RECEIPT_FONT_WEIGHT_BOLD') }}">
                            {{ $cart->salesperson->user->name }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 border border-dark mt-4 rounded">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-left text-nowrap">
                            Item Code
                        </th>
                        <th class="text-left text-nowrap">
                            Product Description
                        </th>
                        <th class="text-left text-nowrap">
                            UOM
                        </th>
                        <th class="text-center text-nowrap">
                            Qty
                        </th>
                        <th class="text-left text-nowrap">
                            Unit Price
                        </th>
                        <th class="text-left text-nowrap">
                            Discount
                        </th>
                        <th class="text-right text-nowrap">
                            Amount
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($receiptItems as $receiptItem)
                        <tr>
                            <td class="text-left text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                {{ object_get($receiptItem->item, 'item_code', null) }}
                            </td>
                            <td class="text-left d-flex flex-col text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                <span>
                                    {{ $receiptItem->item_with_brand }}
                                </span>

                                @if ($receiptItem->expiration)
                                    <span class="text-muted text-md">
                                        {{ $receiptItem->expiration }}
                                    </span>
                                @elseif ($receiptItem->bookingItem)
                                    @foreach ($receiptItem->bookingItem->cartItem->inventories as $inventory)
                                        @if ($inventory->lot_number && $inventory->expiration_at)
                                            <span class="text-muted text-md">
                                                Lot No.: {{ $inventory->lot_number }} | EXP:
                                                {{ Carbon\Carbon::parse($inventory->expiration_at)->format('F j, Y') }}
                                            </span>
                                        @elseif ($inventory->expiration_at)
                                            <span class="text-muted text-md">
                                                EXP:
                                                {{ Carbon\Carbon::parse($inventory->expiration_at)->format('F j, Y') }}
                                            </span>
                                        @elseif ($inventory->lot_number)
                                            <span class="text-muted text-md">
                                                Lot No.: {{ $inventory->lot_number }}
                                            </span>
                                        @endif
                                    @endforeach
                                @endif
                            </td>
                            <td class="text-left text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                {{ $receiptItem->unit_of_measurement }}
                            </td>
                            <td class="text-center  text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                {{ $receiptItem->quantity }}
                            </td>
                            <td class="text-left text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                @money($receiptItem->taxed_price_with_markup * $receiptItem->size_quantity ?? 0, 'PHP')
                            </td>
                            <td class="text-left text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                @if ($receiptItem->is_item_discount_percentage)
                                    {{ $receiptItem->discount_display }}
                                @else
                                    @money($receiptItem->discount_display * $receiptItem->total_quantity ?? 0, 'PHP')
                                @endif
                            </td>
                            <td class="text-right text-xl py-0 {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                                @money($receiptItem->total_amount ?? 0, 'PHP')
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start">
            <div class="mt-4 d-flex flex-col mr-4">
                <div class="d-flex flex-col border border-dark rounded-md p-3" style="width: 20rem; height: 28.5rem">
                    <span class="text-center text-lg font-weight-bold">
                        AUTHORIZED SIGNATURES
                    </span>
                    <div class="d-flex flex-col">
                        @if (env('RECEIPT_AUTHORIZED_SIGNATURES'))
                            <div class="d-flex flex-col mt-13">
                                <span class="text-center text-md border-top border-dark">
                                    PREPARED BY
                                </span>
                            </div>
                            <div class="d-flex flex-col mt-13">
                                <span class="text-center text-md border-top border-dark">
                                    CHECKED BY
                                </span>
                            </div>
                            <div class="d-flex flex-col mt-13">
                                <span class="text-center text-md border-top border-dark">
                                    APPROVED BY
                                </span>
                            </div>
                            <div class="d-flex flex-col mt-13">
                                <span class="text-center text-md border-top border-dark">
                                    CASHIER
                                </span>
                            </div>
                            <div class="d-flex flex-col mt-13">
                                <span class="text-center text-md border-top border-dark">
                                    RELEASED BY
                                </span>
                            </div>
                        @else
                            <span class="border-top border-dark text-center text-md mt-19">
                                ENTRANCE
                            </span>
                            <span class="border-top border-dark text-center text-md mt-19">
                                WAREHOUSE
                            </span>
                            <span class="border-top border-dark text-center text-md mt-19">
                                DISTRIBUTION
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4 p-2 text-center mr-4"
                style="height: 28.5rem; width: 24rem">
                <span class="text-center w-100 text-lg font-weight-bold">
                    NOTES & INSTRUCTIONS
                </span>
                <div class="border-bottom border-dark w-100 mt-2"></div>
                <p class="mt-2" style="font-size: 12px; text-align: left">
                    {{ $cart->notes_and_instructions }}
                </p>
            </div>
            <div class="d-flex flex-col mr-4">
                <div class="border border-dark d-flex flex-col justify-content-between rounded-md text-center mt-4 p-3"
                    style="width: 19rem; height: 23.5rem">
                    <span class="text-center w-100 text-md font-weight-bold">
                        RECEIVED THE ABOVE MERCHANDISE IN GOOD ORDER & CONDITION
                    </span>
                    <span class="border-top border-dark pt-1 mt-7">
                        PRINTED NAME & SIGNATURE OF AUTHORIZED RECIPENT
                    </span>
                    <span class="border-top border-dark pt-1 mt-10 mb-2">
                        DATE RECEIVED
                    </span>
                </div>
                <div class="border border-dark rounded-sm mt-4 d-flex justify-content-between p-4">
                    <span class="text-lg font-weight-bold">
                        REF. NO.:
                    </span>
                    <span class="text-lg">
                        {{ $receipt->reference_number }}
                    </span>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4" style="width: 29rem; height: 28.4rem;">
                <table class="table" style="border-collapse: collapse;">
                    <div class="text-center my-1">
                        <span class="font-weight-bold text-center text-xl">
                            SI SUMMARY
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Gross Amount
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($receipt->gross_amount ?? 0, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Less Discount
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($receipt->total_discount ?? 0, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Net Sales
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($receipt->gross_amount - $receipt->total_discount ?? 0, 'PHP')
                        </span>
                    </div>
                    @php
                        // Determine sales amounts based on VAT type
                        $vatSales = 0;
                        $vatExemptSales = 0;
                        $zeroRatedSales = 0;
                        $vatAmount = 0;
                        
                        $netSales = $receipt->gross_amount - $receipt->total_discount;
                        
                        switch ($cart->vat_type ?? 'vat_sale') {
                            case 'vat_sale':
                                $vatSales = object_get($receipt, 'vatable_sales', 0);
                                $vatAmount = $receipt->vat_amount ?? 0;
                                break;
                            case 'zero_rated':
                                $zeroRatedSales = $netSales;
                                break;
                            case 'vat_exempt':
                                $vatExemptSales = $netSales;
                                break;
                        }
                    @endphp
                    
                    <div
                        class="d-flex justify-content-between my-1 border-top border-3 border-bottom-0 border-right-0 border-left-0 border-secondary">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            VAT Sale
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($vatSales, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            VAT Exempt Sale
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($vatExemptSales, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Zero-Rated Sale
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($zeroRatedSales, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            VAT Amount
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($vatAmount, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Service Charge
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money($receipt->service_charge_amount ?? 0, 'PHP')
                        </span>
                    </div>
                    <div class="d-flex justify-content-between my-1 border-top">
                        <span class="font-weight-bold text-nowrap text-md pl-3 py-2 align-middle">
                            Total Amount
                        </span>
                        <span
                            class="font-weight-bold text-nowrap text-md pr-3 py-2 align-middle {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                            @money(object_get($receipt, 'total_sales', 0), 'PHP')
                        </span>
                    </div>
                </table>
            </div>
        </div>
        <div class="mt-2">
            <div>
                <span class="font-weight-bold text-lg">
                    Cash:
                </span>
                <span>
                    @money($receipt->cash ?? 0, 'PHP')
                </span>
            </div>
            <div>
                <span class="font-weight-bold text-lg">
                    Change:
                </span>
                <span>
                    @money($receipt->change ?? 0, 'PHP')
                </span>
            </div>
        </div>
        <div class="text-center my-20">
            <span class="text-lg text-dark">
                @if (companyReceiptDetails('SALES_INVOICE_VALIDITY_IN_NUMBER') &&
                        companyReceiptDetails('SALES_INVOICE_VALIDITY_IN_WORDS'))
                    "THIS SALES INVOICE SHALL BE VALID FOR
                    {{ strtoupper(companyReceiptDetails('SALES_INVOICE_VALIDITY_IN_WORDS')) }}
                    ({{ companyReceiptDetails('SALES_INVOICE_VALIDITY_IN_NUMBER') }})
                    YEARS FROM THE DATE OF ATP"
                @else
                    @if (env('RECEIPT_FOOTER_MESSAGE'))
                        "{{ env('RECEIPT_FOOTER_MESSAGE') }}"
                    @else
                        "THIS SALES INVOICE SHALL BE VALID FOR FIVE (5) YEARS FROM THE DATE OF ATP"
                    @endif
                @endif
            </span>
        </div>

        <!-- end: Invoice-->
    </div>
</div>
<!--end::Card-->

<!-- begin: Invoice action-->
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-10">
        <div class="DefaultClass">
            <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();">
                <i class="icon-xl la la-receipt"></i>
                Print
            </button>
        </div>
    </div>
</div>
<!-- end: Invoice action-->
