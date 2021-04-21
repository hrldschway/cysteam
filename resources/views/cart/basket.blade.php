@if(isset($productAvailable) && !$productAvailable)
    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
        <div class="alert-icon"><i class="flaticon-warning"></i></div>
        <div class="alert-text"><b>{{ $item->name }}</b> is not enough.</div>
        <div class="alert-close">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="ki ki-close"></i></span>
            </button>
        </div>
    </div>
@endif

@if(isset($quantityMessage) && $quantityMessage)
    <div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
        <div class="alert-icon"><i class="flaticon-warning"></i></div>
        <div class="alert-text"><b>{{ $quantityMessage }}</div>
        <div class="alert-close">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="ki ki-close"></i></span>
            </button>
        </div>
    </div>
@endif

<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2"> Cart </h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body p-0">
        @if (isset($cart))
            <input type="hidden" value="{{ $cart->id }}" class="jquery-cart-id">
            <!--begin::Shopping Cart-->
            <div class="table-responsive">
                <table class="table">
                    <!--begin::Cart Header-->
                    <thead>
                        <tr>
                            <th style="width: 30%">Item</th>
                            <th class="text-center">Qty</th>
                            @if(env('ITEM_DISCOUNT') == 1)
                                <th class="text-center" style="width: 18%">Discount</th>
                            @endif
                            <th class="text-center" >Price</th>
                            <th class="text-right"  style="width: 5%"></th>
                        </tr>
                    </thead>
                    <!--end::Cart Header-->
                    <tbody>
                        <?php $vatableSales = 0; ?>

                        @if (isset($cart->cartItems))
                            @foreach ($cart->cartItems as $cartItem)
                                <tr class="item-wrapper" style="border-bottom: 0" data-price="{{ $cartItem->item->price }}" data-cartitem="{{ $cartItem->id }}">
                                    <td class="align-middle">
                                        <div class="d-inline-flex flex-column">
                                            <span>{{ $cartItem->item->name }}</span>
                                        </div>
                                        @if($cartItem->item->brand)
                                            <span class="label label-sm label-light-gray label-inline text-truncate">
                                                {{ $cartItem->item->brand->name }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle qty-wrapper item-wrapper">
                                        <input type="hidden" class="jquery-item-id" value="{{ $cartItem->item_id }}" />
                                        <button class="btn btn-xs btn-light-success btn-icon mr-2 jquery-cart-qty-decrease" data-element="button" data-item="{{ $cartItem->item_id }}">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </button>
                                        <span class="mr-2 font-weight-bolder">
                                            <input type="text" value="{{ $cartItem->quantity }}" style="width: 30px;" class="text-center jquery-qty-input" data-element="input" data-cartitem="{{ $cartItem->id }}" data-item="{{ $cartItem->item_id }}" />
                                        </span>
                                        <button class="btn btn-xs btn-light-success btn-icon jquery-cart-qty-increase" data-element="button" data-item="{{ $cartItem->item_id }}">
                                            <i class="ki ki-plus icon-xs"></i>
                                        </button>
                                    </td>
                                    @if(env('ITEM_DISCOUNT') == 1)
                                        <td class="align-middle text-center font-weight-bolder">
                                            <span class="jquery-cart-total-price">
                                            {{ $cartItem->discount }} 
                                                @if ($cartItem->discount && $cartItem->discount > 0)
                                                    ({{ ($cartItem->discount / ($cartItem->item->price * $cartItem->quantity)) * 100 }}%)
                                                @endif
                                            </span>
                                            {{-- <input type="text" value="{{ $cartItem->discount }}" class="text-center form-control flex-fill jquery-cart-item-discount" data-element="input" data-cartitem="{{ $cartItem->id }}" data-item="{{ $cartItem->item_id }}" /> --}}
                                        </td>
                                    @endif
                                    <td class="text-center align-middle font-weight-bolder">
                                        <span class="jquery-cart-total-price">
<<<<<<< HEAD
                                            @money((round($cartItem->item->price * 1.12, 2) * $cartItem->quantity) - $cartItem->discount ?? 0, 'PHP')
                                            @php 
                                                $vatableSales += (($cartItem->quantity * $cartItem->item->price) - $cartItem->discount); 
=======
                                            @php
                                                $itemPrice = ($cartItem->price * $cartItem->quantity) - $cartItem->discount;
>>>>>>> 8cb998eb332bf7b1c4e69f127e35f7f802bbafc4
                                            @endphp
                                            {{-- Todo: Check if vattable account --}}
                                            @money(($itemPrice * 0.12) + $itemPrice ?? 0, 'PHP')
                                            {{-- @money(($cartItem->quantity * ($cartItem->price + ($cartItem->price * 0.12))) - $cartItem->discount ?? 0, 'PHP') --}}
                                            @php $vatableSales = $vatableSales + (($cartItem->quantity * $cartItem->item->price) - $cartItem->discount); @endphp
                                        </span>
                                    </td>
                                    <td class="text-right align-middle font-weight-bolder">
                                        <button class="btn btn-xs btn-light-danger btn-icon mr-2 jquery-cart-item-remove">
                                            <i class="ki ki-close icon-xs"></i>
                                        </button>
                                    </td>
                                </tr>

                                @if ($cartItem->sizes->count() > 0)
                                    <tr>
                                        <td colspan="5">
                                            @foreach ($cartItem->sizes as $size)
                                                @for ($i = 1; $i <= $size->pivot->total; $i++)
                                                    <button class="btn btn-secondary btn-sm mr-4">
                                                        {{ $size->name }} &nbsp; &nbsp; <a href="javascript:;" class="btn-delete-size" data-cart-id="{{ $cart->id }}" data-size-id="{{ $size->id }}" data-cart-item-id="{{ $cartItem->id }}"><i class="flaticon2-trash"></i> </a>
                                                    </button>
                                                @endfor
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif

                        <tr>
                            <td class="font-weight-bolder text-right border-bottom-0" colspan="2">
                                @if(env('VATABLE') == 1)
                                    Vatable Sales
                                @else
                                    Gross Sales
                                @endif
                            </td>
                            <td class="font-weight-bolder font-size-h4 text-right border-bottom-0" colspan="2">@money($vatableSales ?? 0, 'PHP')</td>
                        </tr>

                        @if(env('VATABLE') == 1)
                            <tr>
                                <td class="font-weight-bolder text-right border-0" colspan="2">Vat Amount</td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">@money(($vatableSales * 0.12) ?? 0, 'PHP')</td>
                            </tr>
                        @endif

                        <tr>
                            <td class="font-weight-bolder text-right border-0" colspan="2">Total Sales</td>
                            <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">
                                @if(env('VATABLE') == 1)
                                    @money((($vatableSales - $cart->discount) + ($vatableSales * 0.12) + $cart->delivery_charge) ?? 0, 'PHP')
                                @endif
                                @if(env('VATABLE') == 0)
                                    @money($vatableSales ?? 0, 'PHP')
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="p-5">
                    <div class="row">
                        <div class="col-md-6">
                            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="font-weight-bolder">Delivery Charge</label>
                                <div class="input-group">
                                    <input type="text" class="form-control text-right jquery-delivery-charge" placeholder="Delivery Charge" value="{{ number_format($cart->delivery_charge, 2) }}">
                                </div>
                            </div>
                            @if(env('CART_DISCOUNT') == 1)
                                <div class="form-group">
                                    <label class="font-weight-bolder">Discount</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control text-right jquery-discount" placeholder="Discount" value="{{ number_format($cart->discount, 2) }}">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Shopping Cart-->
        @endif
    </div>
    <!--end::Body-->

    <div class="card-footer text-right">
        <button class="btn btn-success font-weight-bolder px-8 jquery-open-checkout-modal" data-toggle="modal" data-target="#checkoutModal" data-route="{{ route('cart.checkout', $cart->id) }}">Check Out</button>
    </div>
</div>

<div class="modal fade" id="checkoutModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Checkout</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body jquery-modal-body jquery-modal-checkout-body"><i class="spinner-border spinner-border-sm mr-2"></i> Opening checkout form.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold jquery-checkout" data-route="{{ route('cart.charge', $cart->id) }}">Charge</button>
            </div>
        </div>
    </div>
</div>
