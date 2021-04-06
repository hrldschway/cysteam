@extends('layouts.admin')

@section('title', "Receipt's Details")

@section('content')

<div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end">
    <!--begin::Button-->
    @if($cart->deliveries->isEmpty())
        <a href="{{ route('deliveries.create', ['cartId' => $cart->id]) }}" class="btn btn-primary font-weight-bolder no-printme m-1">
            Create Delivery
        </a>
    @else
        <a href="{{ route('deliveries.show', $cart->deliveries->first()->id) }}" class="btn btn-primary font-weight-bolder no-printme m-1">
            View Delivery
        </a>
    @endif

    <a href="{{ route('cart.details', $cart->id) }}" class="btn btn-primary font-weight-bolder no-printme m-1">
        Details
    </a>

    <a href="{{ route('medias.show', ['carts', $cart->id]) }}" class="btn btn-white font-weight-bolder no-printme m-1">
        View Documents
    </a>
    <!--end::Button-->
</div>

<!--begin::Card-->
<div class="card card-custom gutter-b">
    <div class="card-body p-0">
        <!-- begin: Invoice-->
        <div class="printme">
            <!-- begin: Invoice header-->
            <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                <div class="col-md-10">
                    <div class="d-flex justify-content-between pb-10 pb-md-20 flex-column flex-md-row">
                        <h1 class="display-5 font-weight-boldest mb-5">{{ $cart->is_paid && $cart->state == "Completed" ? "RECEIPT DETAILS" : "SALES INVOICE" }}</h1>
                        <div class="d-flex flex-column align-items-md-end px-0">
                            <span class=" d-flex flex-column align-items-md-end opacity-70">
                                <span>
                                    <img src="{{ env("COMPANY_RECEIPT_LOGO") }}" class="h-40px">
                                </span>
                                <span>{{ env('COMPANY') }}</span>
                                <span>{{ env('COMPANY_ADDRESS') }}</span>
                            </span>
                        </div>
                    </div>
                    <div class="border-bottom w-100"></div>
                    <div class="d-flex justify-content-between pt-5">
                        <div class="d-flex flex-column flex-root">
                            <span class="font-weight-bolder mb-2">REFERENCE NO.</span>
                            <span class="opacity-70">{{ $cart->reference_number }}</span>
                        </div>
                        <div class="d-flex flex-column flex-root">
                            <span class="font-weight-bolder mb-2">ORDER DATE</span>
                            <span class="opacity-70">{{ $cart->created_at }}</span>
                        </div>
                        <div class="d-flex flex-column flex-root">
                            <span class="font-weight-bolder mb-2">DELIVERED TO.</span>
                            <span class="opacity-70">
                                @if(env('DISTRIBUTOR_POS'))
                                    {{ object_get($cart->customer, 'company', null) }} {{ object_get($cart->customer, 'extension_name', null) }}
                                @else
                                    {{ object_get($cart->customer, 'company', object_get($cart->customer, 'personnel_name', null)) }}
                                @endif
                        </div>
                    </div>
                    @if ($cart->si_number)
                        <div class="d-flex flex-column flex-root mt-2">
                            <span class="font-weight-bolder mb-2">SALES INVOICE NO.</span>
                            <span class="opacity-70">{{ $cart->si_number }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <!-- end: Invoice header-->

            <!-- begin: Invoice body-->
            <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                <div class="col-md-10">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="pl-0 font-weight-bold text-muted  text-uppercase"> Ordered Items</th>
                                    <th class="text-center font-weight-bold text-muted text-uppercase"> Qty</th>
                                    <th class="text-center font-weight-bold text-muted text-uppercase"> Unit Price</th>
                                    <th class="text-center font-weight-bold text-muted text-uppercase"> Total</th>
                                    @if(env('ITEM_DISCOUNT') == 1)
                                        <th class="text-center font-weight-bold text-muted text-uppercase"> Item Discount</th>
                                    @endif
                                    <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">Amount Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart->cartItems as $cartItem)
                                <tr>
                                    <td class="pt-2 d-flex align-items-center">
                                        <ul>
                                            <li>
                                                <span class="font-weight-boldest">
                                                    {{ $cartItem->item->name }}
                                                </span>
                                            </li>
                                            <li class="opacity-70 mb-2">
                                                <div>
                                                    @if ($cartItem->item->brand)
                                                        Brand: {{ $cartItem->item->brand->name }} |
                                                    @endif
                                                    @foreach ($cartItem->inventories as $inventory)
                                                        @if ($inventory->pivot->quantity != 0)
                                                            
                                                                {{ $inventory->pivot->quantity }}pcs | 
                                                                @php
                                                                    $inventory = $inventory->find($inventory->pivot->inventory_id)
                                                                @endphp
                                                                
                                                                @foreach ($inventory->lots as $lot)
                                                                    Lot No.: {{  $lot->lot_number }} | Expiry Date: {{ $lot->expiration_date }}
                                                                @endforeach
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </li>
                                        </ul>
                                    </td>
                                    <td class="text-right pt-2 text-center">{{ $cartItem->quantity }}x</td>
                                    <td class="text-right pt-2 text-center">{{ $cartItem->price }}</td>
                                    <td class="text-right pt-2 text-center">@money($cartItem->quantity * $cartItem->price ?? 0 , 'PHP')</td>
                                    @if(env('ITEM_DISCOUNT') == 1)
                                        <td class="text-right pt-2 text-center">@money($cartItem->discount ?? 0, 'PHP')</td>
                                    @endif
                                    <td class="pr-0 pt-2 text-right">@money(($cartItem->quantity * $cartItem->price) - $cartItem->discount ?? 0, 'PHP')</td>
                                </tr>
                                @endforeach
                                <tr class="font-weight-boldest">
                                    <td class="pt-0 pt-2 d-flex align-items-center"></td>
                                    <td class="text-right pt-2 align-middle"></td>
                                    <td class="text-right pt-2 align-middle"></td>
                                    <td class="text-right pt-2 align-middle"></td>
                                    <td class="text-right pt-2 align-middle" style="width:180px;">Delivery Charge</td>
                                    <td class="pr-0 pt-2 text-right align-middle">@money($cart->delivery_charge ?? 0, 'PHP')</td>
                                </tr>
                                <tr class="font-weight-boldest">
                                    <td class="border-0 pt-0 pt-2 d-flex align-items-center"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle">Vatable Sales</td>
                                    <td class="border-0 pr-0 pt-2 text-right align-middle">@money($cart->vatable_sales ?? 0, 'PHP')</td>
                                </tr>
                                <tr class="font-weight-boldest border-0">
                                    <td class="border-0 pt-0 pt-2 d-flex align-items-center"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle"></td>
                                    <td class="border-0 text-right pt-2 align-middle">Vat Amount</td>
                                    <td class="border-0 pr-0 pt-2 text-right align-middle">@money($cart->vat_amount ?? 0, 'PHP')</td>
                                </tr>

                                {{-- @if (env('CART_DISCOUNT') == true)
                                    @if(env('CART_DISCOUNT') == 1)
                                    <tr class="font-weight-boldest border-0">
                                        <td class="border-0 border-0 pt-0 pt-2 d-flex align-items-center"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle">Discount</td>
                                        <td class="border-0 pr-0 pt-2 text-right align-middle">@money($cart->discount ?? 0, 'PHP')</td>
                                    </tr>
                                    @endif
                                @else --}}
                                    @if(env('ITEM_DISCOUNT', 'CART_DISCOUNT') == 1)
                                    <tr class="font-weight-boldest border-0">
                                        <td class="border-0 border-0 pt-0 pt-2 d-flex align-items-center"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle"></td>
                                        <td class="border-0 text-right pt-2 align-middle">Discount</td>
                                        <td class="border-0 pr-0 pt-2 text-right align-middle">
                                            @if ($cart->total_discount == true)
                                                @money($cart->total_discount ?? 0, 'PHP')
                                            @else
                                                @money($cart->discount ?? 0, 'PHP')
                                            @endif </td>
                                    </tr>
                                    @endif
                                {{-- @endif --}}
                        
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end: Invoice body-->

            <!-- begin: Invoice footer-->
            <div
                class="row justify-content-center bg-gray-100 py-8 px-8 py-md-10 px-md-0 mx-0">
                <div class="col-md-10">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="font-weight-bold text-muted  text-uppercase">PAYMENT TYPE</th>
                                    <th class="font-weight-bold text-muted  text-uppercase">PAYMENT STATUS</th>
                                    <th class="font-weight-bold text-muted  text-uppercase">PAYMENT DATE</th>
                                    @if($cart->is_paid == 0)
                                        <th class="font-weight-bold text-muted  text-uppercase text-right">TOTAL PAYABLE</th>
                                    @else
                                        <th class="font-weight-bold text-muted  text-uppercase text-right">TOTAL PAID</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="font-weight-bolder">
                                    <td>{{ $cart->payment_type }}</td>
                                    <td>Success</td>
                                    <td>{{ date('F j, Y H:i:s A', strtotime($cart->created_at)) }}</td>
                                    <td class="text-primary font-size-h3 font-weight-boldest text-right">@money(($cart->total_sales - $cart->discount) ?? 0, 'PHP')</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end: Invoice footer-->
        </div>

        <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
            <div class="col-md-4 mt-5 d-flex-column">
                <span class="font-weight-bolder mb-2">Delivered by: </span>
                <div>
                    @if ($cart->driver_id)
                        <div class="mt-5 align-left">
                            <span class="font-weight-bolder mb-2">Driver: </span>
                            <span class="opacity-70">{{ $cart->driver->name }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-4 mt-5 text-center font-weight-bolder inline-flex mb-2">
                <span class="font-weight-bolder mb-2">Received by: </span>
            </div>
        </div>

        <!-- begin: Invoice action-->
        <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
            <div class="col-md-10">
                <div class="">
                    <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
                </div>
            </div>
        </div>
        <!-- end: Invoice action-->

        <!-- end: Invoice-->
    </div>
</div>
<!--end::Card-->


@endsection
