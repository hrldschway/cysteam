<!--begin::Card-->
<div class="card card-custom">
    <div class="card-body">
        <!-- begin: Invoice-->
        <div class="d-flex align-items-center justify-content-between">
            <div class="printme">
                <h1 class="text-left" style="font-weight: 600; letter-spacing: 2px">{{ env('COMPANY') }}</h1>
                <h1 class="text-left" style="font-weight: 600;">CHARGE INVOICE</h1>
            </div>

            {{-- <div class="d-flex flex-col align-items-end"> --}}
                <div class="">
                    @if ($cart->si_number)
                        <span class="text-left font-weight-bold" style="font-size: 1.6rem">SI No.: <span class="text-danger">{{ $cart->si_number }}</span></span><br/>
                        <span class="text-left" style="font-size: 1.6rem"> SI Date: 
                    @elseif ($cart->dr_number)
                        <span class="text-left font-weight-bold" style="font-size: 1.6rem">DR No.: <span class="text-danger">{{ $cart->dr_number }}</span></span><br/>
                        <span class="text-left" style="font-size: 1.6rem"> DR Date: 
                    @else
                        <span class="text-left" style="font-size: 1.6rem"> Receipt Date: 
                    @endif
                    @if ($cart->receipt_date)
                        {{ Carbon\Carbon::parse($cart->receipt_date)->format('F j, Y') }} </span>
                    @else
                        {{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }} </span>
                    @endif
                </div>
            {{-- </div> --}}
        </div>

        <div class="d-flex justify-content-around mt-5">
            <div class="border border-dark rounded-md p-5 mr-2" style="height: 8rem; width: 50rem;">
                <span class="font-weight-bold text-xl">OFFICE ADDRESS:</span>
                <p class="text-lg">{{ env('COMPANY_ADDRESS') }}</p>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-3 text-left text-dark text-lg">Ship to:</span>
                    <span class="col-9 text-left ml-10 text-lg">
                        {{ object_get($cart->customer, 'company', null) }}
                        @if(env('DISTRIBUTOR_POS'))
                            {{ object_get($cart->customer, 'extension_name', null) }}
                        @else
                            {{ object_get($cart->customer, 'personnel_name', null) }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-left text-dark text-lg">Remarks:</span>
                    <span class="col-9 text-left ml-10 text-lg">{{ $cart->description }}</span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-around mt-4">
            <div class="d-flex flex-col justify-content-between border border-dark rounded-md p-5 mr-2" style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">Sold to:</span>
                    <span class="col-9 text-left ml-10 text-lg">
                        {{ object_get($cart->customer, 'company', null) }}
                        @if(env('DISTRIBUTOR_POS'))
                            {{ object_get($cart->customer, 'extension_name', null) }}
                        @else
                            {{ object_get($cart->customer, 'personnel_name', null) }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-lg">TIN:</span>
                    <span class="col-9 text-left ml-10 text-lg">
                        {{ object_get($cart->customer, 'tin', null) }}
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-dark text-nowrap text-lg">Billing Address:</span>
                    <span class="col-9 text-left ml-10 text-lg">
                        {{ object_get($cart->customer, 'street', null) }}
                        {{ object_get($cart->customer->barangay, 'name', null) }}
                        {{ object_get($cart->customer->municipality, 'name', null) }}
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 8rem; width: 50rem">
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">PO No.:</span>
                    <span class="col-9 text-left ml-10">
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">Bill Terms:</span>
                    <span class="col-9 text-left ml-10">
                        @if ($cart->customer->payment_terms)
                            {{ $cart->customer->payment_terms }}
                        @else
                            Due date at {{ Carbon\Carbon::parse($cart->due_date_at)->format('F j, Y') }}
                        @endif
                    </span>
                </div>
                <div class="d-flex">
                    <span class="col-3 text-nowrap text-lg">Salesman:</span>
                    <span class="col-9 text-left ml-10 text-lg">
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
                    @foreach($cart->cartItems as $cartItem)
                        @foreach($cartItem->sizes as $size)
                            @php
                                $quantity = object_get($size->pivot, 'total', 1) * $size->quantity;
                                $vatAmount = abs((($cartItem->item->price * $cartItem->quantity) - $cartItem->discount) * 0.12);
                                // $unitPrice = (($vatAmount / $cartItem->quantity) + object_get($cartItem->item, 'price', 0));
                                $unitPrice = ($cartItem->price * 1.12);
                                
                                if (!empty($cart->customer->pricing->discount_rate)) {
                                    $discount = ($unitPrice * $quantity) / $cart->customer->pricing->discount_rate;
                                } else {
                                    $discount = 0;
                                }

                                $totalAmount = ($unitPrice * $quantity) - $discount;
                            @endphp
                            <tr>
                                <td class="text-left text-xl py-0">{{ object_get($cartItem->item, 'item_code', null) }}</td>
                                <td class="text-left d-flex flex-col text-xl py-0">
                                    <span>{{ object_get($cartItem->item, 'name', null) }}</span>
                                    @foreach($cartItem->inventories as $inventory)
                                        @foreach($inventory->lots as $lot)
                                            <span>({{ object_get($lot, 'lot_number', null) }})</span>
                                        @endforeach
                                    @endforeach
                                </td>
                                <td class="text-left text-xl py-0">
                                    {{ $size->unit_of_measurement }}
                                </td>
                                <td class="text-center  text-xl py-0">
                                    {{ object_get($size->pivot, 'total', 1) }}
                                </td>
                                <td class="text-left text-xl py-0">
                                    {{ $cartItem->item->price + ($cartItem->item->price * 0.12) }}
                                </td>
                                <td class="text-left text-xl py-0">
                                    {{-- @money($cartItem->discount ?? 0 / ($cartItem->quantity 
                                        / ($size->quantity * $size->pivot->total)), 'PHP') --}}
                                    {{ number_format(($cartItem->discount / ($cartItem->item->price * $cartItem->quantity)) * 100) }} %
                                </td>
                                <td class="text-right text-xl py-0">
                                    {{-- @money(($cartItem->item->price * ($size->quantity * $size->pivot->total)), 'PHP') --}}
                                    @money($totalAmount, 'PHP')
                                </td>
                            </tr>
                        @endforeach

                        @if($cartItem->quantity > $cartItem->totalSizeQuantity)
                            @php
                                $quantity = ($cartItem->quantity - $cartItem->totalSizeQuantity);
                                $vatAmount = abs((($cartItem->item->price * $cartItem->quantity) - $cartItem->discount) * 0.12);
                                // $unitPrice = (($vatAmount / $cartItem->quantity) + object_get($cartItem->item, 'price', 0));
                               
                                $unitPrice = ($cartItem->price * 1.12);
                                
                                if (!empty($cart->customer->pricing->discount_rate)) {
                                    $discount = ($unitPrice * $quantity) / $cart->customer->pricing->discount_rate;
                                } else {
                                    $discount = 0;
                                }

                                $totalAmount = ($unitPrice * $quantity) - $discount;
                            @endphp
                            <tr>
                                <td class="text-left text-xl py-0">{{ object_get($cartItem->item, 'item_code', null) }}</td>
                                <td class="text-left d-flex flex-col py-0">
                                    <span class="text-xl">{{ object_get($cartItem->item, 'name', null) }}</span>
                                    @foreach($cartItem->inventories as $inventory)
                                        @foreach($inventory->lots as $lot)
                                            <span>({{ object_get($lot, 'lot_number', null) }})</span>
                                        @endforeach
                                    @endforeach
                                </td>
                                <td class="text-left text-xl py-0">
                                    PCS 
                                </td>
                                <td class="text-center text-xl py-0">
                                    {{ $cartItem->quantity - $cartItem->totalSizeQuantity }}
                                </td>
                                <td class="text-left text-xl py-0">
                                    {{ $cartItem->item->price + ($cartItem->item->price * 0.12) }}
                                    {{-- @money(object_get($cartItem->item, 'price', 0), 'PHP') --}}
                                </td>
                                <td class="text-left text-xl py-0">
                                    {{-- @money($cartItem->discount ?? 0 / ($cartItem->quantity 
                                        / ($cartItem->quantity - $cartItem->totalSizeQuantity)), 'PHP') --}}
                                    {{ number_format(($cartItem->discount / ($cartItem->item->price * $cartItem->quantity)) * 100) }} %
                                </td>
                                <td class="text-right text-xl py-0">
                                    {{-- @money(($cartItem->item->price * ($cartItem->quantity - $cartItem->totalSizeQuantity)), 'PHP') --}}
                                    @money($totalAmount, 'PHP')
                                </td>
                            </tr>
                        @endif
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
                    It is undestood that seller (trustor) retains full legal ownership of the above goods until buyer 
                    (trustee) agrees to effect full payment at the seller's business address and to pay penalty of 5% 
                    per month on all overdue accounts in accordance with the terms of payment stated herein plus all the 
                    incidental cost of collection (10%) and attorney's fees and other damages (25%) venue of any legal 
                    action is vested in the proper courts of Puerto Princesa City.
                </p>
            </div>
            <div class="d-flex flex-col mr-4">
                <div class="border border-dark d-flex flex-col justify-content-between rounded-md text-center mt-4 p-3 d-flex flex-col" style="width: 19rem; height: 23.5rem">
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
                    <span class="text-lg">{{ $cart->reference_number }}</span>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4" style="width: 22rem; height: 28.5rem;">
                <table class="table">
                    @php
                        $grossAmount = 0;
                        $totalItemPrice = 0;
                        foreach ($cart->cartItems as $cartItem) {
                            $itemPrice = ($cartItem->price * $cartItem->quantity);
                            $totalPrice = ($itemPrice * 0.12) + $itemPrice;

                            $grossAmount += $totalPrice;
                            $totalItemPrice += $itemPrice;
                        }

                        $vatSale = $totalItemPrice - $cart->cartItems->sum('discount');
                        $vatAmount = $vatSale * 0.12
                    @endphp
                    <div class="text-center my-1">
                        <span class="font-weight-bold text-center text-xl">SI SUMMARY</span>
                    </div>
                    <tbody>
                      <tr>
                        <td class="text-left text-nowrap text-md">Gross Amount</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money(object_get($cart, 'gross_profit', 0), 'PHP') --}}
                            @money($grossAmount, 'PHP')
                        </td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">Less: Discount</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money(object_get($cart, 'total_discount', 0), 'PHP') --}}
                            @if (!empty($cart->customer->pricing->discount_rate))
                                @money($grossAmount / $cart->customer->pricing->discount_rate, 'PHP')
                            @else
                                @money(0, 'PHP')
                            @endif
                        </td>
                      </tr>

                      <tr style="border-bottom: 2px solid #ccc">
                        <td class="text-left text-nowrap text-md">Net Sales</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money((object_get($cart, 'total_sales', 0) + $cart->cartItems->sum('discount')) - object_get($cart, 'total_discount', 0), 'PHP') --}}
                            @if (!empty($cart->customer->pricing->discount_rate))
                                @money($grossAmount - ($grossAmount / $cart->customer->pricing->discount_rate), 'PHP')
                            @else
                                @money($grossAmount, 'PHP')
                            @endif
                        </td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Sale</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money(object_get($cart, 'vatable_sales', 0), 'PHP') --}}
                            @money($vatSale, 'PHP')
                        </td>
                      </tr>

                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Exempt Sale</td>
                        <td class="text-right text-nowrap text-md"></td>
                      </tr>
                      
                      <tr>
                        <td class="text-left text-nowrap text-md">Zero-Rated Sale</td>
                        <td class="text-right text-nowrap text-md"></td>
                      </tr>

                      <tr>
                        <td class="text-left text-nowrap text-md">VAT Amount</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money(object_get($cart, 'vat_amount', 0), 'PHP') --}}
                            @money($vatAmount, 'PHP')
                        </td>
                      </tr>
                      
                      <div>
                        <td class="text-left text-nowrap font-weight-bold text-lg text-md">Total Amount</td>
                        <td class="text-right text-nowrap text-md">
                            {{-- @money(object_get($cart, 'total_sales', 0), 'PHP') --}}
                            @money($vatSale + $vatAmount, 'PHP')
                        </td>
                      </div>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center my-20">
            <span class="text-lg text-dark">
                "THIS SALES INVOICE SHALL BE VALID FOR FIVE (5) YEARS FROM THE DATE OF ATP"
            </span>
        </div>

        <!-- end: Invoice-->
    </div>
</div>
<!--end::Card-->

<!-- begin: Invoice action-->
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-10">
        <div class="">
            <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
        </div>
    </div>
</div>
<!-- end: Invoice action-->