@if(isset($productAvailable) && !$productAvailable)
<div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
    <div class="alert-icon"><i class="flaticon-warning"></i></div>
<<<<<<< HEAD
    <div class="alert-text"><b>{{ $item->name }}</b> is not enough.</div>
=======
    <div class="alert-text"><b>{{ $cartItem->name }}</b> is not enough.</div>
>>>>>>> 5a37c879fefcd523f2048272c12e27a1626b8828
    <div class="alert-close">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true"><i class="ki ki-close"></i></span>
        </button>
    </div>
</div>
@endif

<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2">
            <span class="card-label font-weight-bolder text-dark mb-1">Cart</span>
            <span class="text-muted mt-2 font-weight-bold font-size-sm">Basket</span>
        </h3>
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
                            <th class="text-center" style="width: 40%">Qty</th>
                            <th class="text-right"  style="width: 25%">Price</th>
                            <th class="text-right"  style="width: 5%"></th>
                        </tr>
                    </thead>
                    <!--end::Cart Header-->
                    <tbody>
                        <?php $subTotal = 0; ?>

                        @if (isset($cart->cartItems))
                            @foreach ($cart->cartItems as $cartItem)
                                <tr class="item-wrapper" data-price="{{ $cartItem->item->item_price }}" data-cartitem="{{ $cartItem->id }}">
                                    <td class="align-middle">
                                        <div class="d-inline-flex flex-column">
                                            <span>{{ $cartItem->item->name }}</span>
                                            @if($cartItem->item->brand)
                                                <span class="label label-sm label-light-success label-inline text-truncate">
                                                    {{ $cartItem->item->brand->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center align-middle qty-wrapper item-wrapper">
                                        <input type="hidden" class="jquery-item-id" value="{{ $item->item_id }}" />
                                        <button class="btn btn-xs btn-light-success btn-icon mr-2 jquery-cart-qty-decrease" data-element="button" data-item="{{ $item->item_id }}">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </button>
                                        <span class="mr-2 font-weight-bolder">
                                            <input type="text" value="{{ $item->quantity }}" style="width: 30px;" class="text-center jquery-qty-input" data-element="input" data-cartitem="{{ $item->id }}" data-item="{{ $item->item_id }}" />
                                        </span>
                                        <button class="btn btn-xs btn-light-success btn-icon jquery-cart-qty-increase" data-element="button" data-item="{{ $item->item_id }}">
=======
                                        <input type="hidden" class="jquery-item-id" value="{{ $cartItem->item_id }}" />
                                        <button class="btn btn-xs btn-light-success btn-icon mr-2 jquery-cart-qty-decrease" data-element="button" data-item="{{ $cartItem->item_id }}">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </button>
                                        <span class="mr-2 font-weight-bolder">
                                            <input type="text" value="{{ $cartItem->quantity }}" style="width: 30px;" class="text-center jquery-qty-input" data-element="input" data-cartitem="{{ $cartItem->id }}" data-item="{{ $cartItem->item_id }}" />
                                        </span>
                                        <button class="btn btn-xs btn-light-success btn-icon jquery-cart-qty-increase" data-element="button" data-item="{{ $cartItem->item_id }}">
>>>>>>> 5a37c879fefcd523f2048272c12e27a1626b8828
                                            <i class="ki ki-plus icon-xs"></i>
                                        </button>
                                    </td>
                                    <td class="text-right align-middle font-weight-bolder">
                                        <span class="jquery-cart-total-price">
<<<<<<< HEAD
                                            @money($item->quantity * $item->item->price ?? 0, 'PHP')
                                            @php $subTotal = $subTotal + ($item->quantity * $item->item->price); @endphp
=======
                                            @money($cartItem->quantity * $cartItem->item->item_price ?? 0, 'PHP')
                                            @php $subTotal = $subTotal + ($cartItem->quantity * $cartItem->item->item_price); @endphp
>>>>>>> 5a37c879fefcd523f2048272c12e27a1626b8828
                                        </span>
                                    </td>
                                    <td class="text-right align-middle font-weight-bolder">
                                        <button class="btn btn-xs btn-light-danger btn-icon mr-2 jquery-cart-item-remove">
                                            <i class="ki ki-close icon-xs"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                        <tr>
                            <td class="font-weight-bolder text-right pt-6" colspan="2">
                                Delivery Charge
                            </td>
                            <td class="font-weight-bolder font-size-h4 text-right" colspan="2">
                                <input type="text" class="form-control text-right jquery-delivery-charge" placeholder="Delivery Charge" value="{{ number_format($cart->delivery_charge, 2) }}">
                            </td>
                        </tr>

                        <tr>
                            <td class="font-weight-bolder text-right border-bottom-0" colspan="2">
                                @if(env('VATABLE') == 1)
                                    Vatable Sales
                                @else
                                    Gross Sales
                                @endif
                            </td>
                            <td class="font-weight-bolder font-size-h4 text-right border-bottom-0" colspan="2">@money($subTotal ?? 0, 'PHP')</td>
                        </tr>

                        @if(env('VATABLE') == 1)
                            <tr>
                                <td class="font-weight-bolder text-right border-0" colspan="2">Vat Amount</td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">@money(($subTotal * 0.12) ?? 0, 'PHP')</td>
                            </tr>
                        @endif

                        <tr>
                            <td class="font-weight-bolder text-right border-0" colspan="2">Total Sales</td>
                            <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">
                                @if(env('VATABLE') == 1)
                                    @money(($subTotal + ($subTotal * 0.12) + $cart->delivery_charge) ?? 0, 'PHP')
                                @endif
                                @if(env('VATABLE') == 0)
                                    @money($subTotal ?? 0, 'PHP')
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" class="border-0 pt-10">
                                <form>
                                    <div class="form-group row">
                                        <div class="col-md-3 d-flex align-items-center">
                                            <label class="font-weight-bolder">Discount</label>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="input-group">
                                                <input type="text" class="form-control jquery-discount" placeholder="Add discount" value="{{ number_format($cart->discount, 2) }}">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </td>
                            <td colspan="2" class="border-0 text-right pt-10">
                                <button class="btn btn-success font-weight-bolder px-8 jquery-open-checkout-modal" data-toggle="modal" data-target="#checkoutModal" data-route="{{ route('cart.checkout', $cart->id) }}">Check Out</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!--end::Shopping Cart-->
        @endif
    </div>
    <!--end::Body-->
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
