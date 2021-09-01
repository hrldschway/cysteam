<!--begin::Card-->
<div class="card card-custom">
    <div class="card-body">
        <!-- begin: Invoice-->
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">{{ companyDetails('NAME') }}</h1>
            </div>

            <div class="">
                @if ($cart->si_number)
                    <span class="text-left font-weight-bold" style="font-size: 1.6rem">SI No.: <span class="text-danger">{{ $cart->si_number }}</span></span><br/>
                    <span class="text-left" style="font-size: 1.6rem; font-weight: 600"> SI Date: 
                @elseif ($cart->dr_number)
                    <span class="text-left font-weight-bold" style="font-size: 1.6rem">DR No.: <span class="text-danger">{{ $cart->dr_number }}</span></span><br/>
                    <span class="text-left" style="font-size: 1.6rem; font-weight: 600"> DR Date: 
                @else
                    <span class="text-left" style="font-size: 1.6rem; font-weight: 600"> Receipt Date: 
                @endif

                @if ($cart->receipt_date)
                    {{ Carbon\Carbon::parse($cart->receipt_date)->format('F j, Y') }} </span>
                @else
                    {{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }} </span>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-around mt-5">
            <div class="border border-dark rounded-md p-5 mr-2 d-flex flex-col align-items-start" style="height: 8rem; width: 50rem;">
                <span class="font-weight-bold text-xl">OFFICE ADDRESS:</span>
                <p style="font-weight: 600" class="text-lg">{{ companyDetails('ADDRESS') }}</p>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-3 text-left text-dark text-lg">Ship to:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">
                        {{ object_get($cart->customer, 'name', null) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-left text-dark text-lg">Remarks:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">{{ $cart->description }}</span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-around mt-4">
            <div class="d-flex flex-col justify-content-between border border-dark rounded-md p-5 mr-2" style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">Sold to:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">
                        {{ object_get($cart->customer, 'name', null) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">TIN:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">
                        {{ object_get($cart->customer, 'tin', null) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-nowrap text-lg">Billing Address:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">
                        {{ object_get($cart->customer, 'street', null) }}
                        {{ object_get($cart->customer->barangay, 'name', null) }}
                        {{ object_get($cart->customer->municipality, 'name', null) }}
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 8rem; width: 50rem">
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">PO No.:</span>
                    <span class="col-9 text-left ml-10" style="font-weight: 600">
                        {{ $cart->po_number }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">Bill Terms:</span>
                    <span class="col-9 text-left ml-10" style="font-weight: 600">
                        @if ($cart->customer->payment_terms)
                            {{ $cart->customer->payment_terms }}
                        @else
                            Due date at {{ Carbon\Carbon::parse($cart->due_date_at)->format('F j, Y') }}
                        @endif
                        
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">Salesman:</span>
                    <span class="col-9 text-left ml-10 text-lg" style="font-weight: 600">
                        {{ object_get($cart->salesman, 'name', null) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 border border-dark mt-4 rounded">
            <table class="table">
                <thead>
                  <tr>
                    <th class="text-left text-nowrap">Item Code</th>
                    <th class="text-left text-nowrap">Product Description</th>
                    <th class="text-left text-nowrap">UOM</th>
                    <th class="text-center text-nowrap">Qty</th>
                    <th class="text-left text-nowrap">Unit Price</th>
                    <th class="text-left text-nowrap">Discount</th>
                    <th class="text-right text-nowrap">Amount</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($receipt->receiptItems as $receiptItem)
                            <tr>
                                <td class="text-left text-xl py-0" style="font-weight: 600">
                                    {{ object_get($receiptItem->item, 'item_code', null) }}
                                </td>
                                <td class="text-left d-flex flex-col text-xl py-0" style="font-weight: 600">
                                    <span>{{ $receiptItem->item_with_brand }}</span>
                                    @if ($receiptItem->bookingItem)
                                        @foreach ($receiptItem->bookingItem->cartItem->inventories as $inventory)
                                            @foreach ($inventory->lots as $lot)
                                                <span class="text-muted text-md">{{ $lot->lot_number }} ({{ $lot->expiration_date }})</span>
                                            @endforeach
                                        @endforeach
                                    @endif
                                </td>
                                <td class="text-left text-xl py-0" style="font-weight: 600">
                                    {{ $receiptItem->unit_of_measurement }}
                                </td>
                                <td class="text-center  text-xl py-0" style="font-weight: 600">
                                    {{ $receiptItem->quantity }}
                                </td>
                                <td class="text-left text-xl py-0" style="font-weight: 600">
                                    @money($receiptItem->price_with_tax ?? 0 , 'PHP')
                                </td>
                                <td class="text-left text-xl py-0" style="font-weight: 600">
                                    @if($receiptItem->is_item_discount_percentage)
                                        {{ $receiptItem->discount_display }} 
                                    @else
                                        @money($receiptItem->discount_display 
                                            * $receiptItem->total_quantity ?? 0, 'PHP')
                                    @endif
                                </td>
                                <td class="text-right text-xl py-0" style="font-weight: 600">
                                    @money($receiptItem->total_quantity * $receiptItem->unit_price_with_discount ?? 0, 'PHP')
                                </td>
                            </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start">
            <div class="mt-4 d-flex flex-col mr-4">

                <div class="d-flex flex-col border border-dark rounded-md p-3" style="width: 20rem; height: 23rem">
                    <span class="text-center text-lg font-weight-bold">AUTHORIZED SIGNATURES</span>
                    <div class="d-flex flex-col">
                        <span class="border-top border-dark text-center text-md mt-19">ENTRANCE</span>
                        <span class="border-top border-dark text-center text-md mt-19">WAREHOUSE</span>
                        <span class="border-top border-dark text-center text-md mt-19">DISTRIBUTION</span>
                    </div>

                </div>
                <div class="d-flex flex-col mt-4">
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">WHITE</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Collection Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">PINK</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Customer Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">BLUE</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Accounting Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">YELLOW</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Distribution Copy</span>
                    </div>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4 p-2 text-center mr-4" style="height: 28.5rem; width: 24rem">
                <span class="text-center w-100 text-lg font-weight-bold">TERMS & CONDITIONS</span>
                <div class="border-bottom border-dark w-100 mt-2"></div>
                <p class="mt-2 text-justify" style="font-size: 12px; text-align: left">
                    {{ companyDetails('TERMS_AND_CONDITIONS') }}
                </p>
            </div>
            <div class="d-flex flex-col mr-4">
                <div class="border border-dark d-flex flex-col justify-content-between rounded-md text-center mt-4 p-3" style="width: 19rem; height: 23.5rem">
                    <span class="text-center w-100 text-md font-weight-bold">
                        RECEIVED THE ABOVE MERCHANDISE IN GOOD ORDER & CONDITION
                    </span>
                    {{-- <div class="d-flex flex-col justify-content-between"> --}}
                        <span class="border-top border-dark pt-1 mt-7">
                            PRINTED NAME & SIGNATURE OF AUTHORIZED RECIPENT
                        </span>
                        <span class="border-top border-dark pt-1 mt-10 mb-2">
                            DATE RECEIVED
                        </span>
                    {{-- </div> --}}
                </div>
                <div class="border border-dark rounded-sm mt-4 d-flex justify-content-between p-4">
                    <span class="text-lg font-weight-bold">REF. NO.:</span>
                    <span class="text-lg">{{ $receipt->reference_number }}</span>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4" style="width: 29rem; height: 28.5rem;">
                <table class="table">
                    <div class="text-center my-1">
                        <span class="font-weight-bold text-center text-xl">SI SUMMARY</span>
                    </div>
                    <tbody>
                      <tr>
                        <td class="text-left text-nowrap text-md">Gross Amount</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
                            @money($receipt->gross_amount ?? 0, 'PHP')
                        </td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">Less Discount</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
                            @money($receipt->total_discount ?? 0, 'PHP')
                        </td>
                      </tr>

                      <tr style="border-bottom: 2px solid #ccc">
                        <td class="text-left text-nowrap text-md">Net Sales</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
                            @money($receipt->gross_amount - ($receipt->total_discount) ?? 0, 'PHP')
                        </td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Sale</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
							@money(object_get($receipt, 'vatable_sales', 0), 'PHP')
                        </td>
                      </tr>

                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Exempt Sale</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600"></td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">Zero-Rated Sale</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600"></td>
                      </tr>

                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Amount</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
                            @money($receipt->vat_amount ?? 0, 'PHP')
                        </td>
                      </tr>
                      
                      <div>
                        <td class="text-left text-nowrap font-weight-bold text-lg text-md">Total Amount</td>
                        <td class="text-right text-nowrap text-md" style="font-weight: 600">
                            @money(object_get($receipt, 'total_sales', 0), 'PHP')
                        </td>
                      </div>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center my-20">
            <span class="text-lg text-dark">
                @if (companyDetails('SALES_INVOICE_VALIDITY_IN_NUMBER') && companyDetails('SALES_INVOICE_VALIDITY_IN_WORDS'))
                    "THIS SALES INVOICE SHALL BE VALID FOR 
                    {{ strtoupper(companyDetails('SALES_INVOICE_VALIDITY_IN_WORDS')) }} 
                    ({{ companyDetails('SALES_INVOICE_VALIDITY_IN_NUMBER') }}) 
                    YEARS FROM THE DATE OF ATP"
                @else
                    "THIS SALES INVOICE SHALL BE VALID FOR FIVE (5) YEARS FROM THE DATE OF ATP"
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
            <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
        </div>
    </div>
</div>
<!-- end: Invoice action-->