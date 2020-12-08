@if(isset($productAvailable) && !$productAvailable)
<div class="alert alert-custom alert-outline-danger fade show mb-5" role="alert">
    <div class="alert-icon"><i class="flaticon-warning"></i></div>
    <div class="alert-text"><b>{{ $medicine->name }}</b> is not enough.</div>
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
                            <th style="width: 40%">Item</th>
                            <th class="text-center" style="width: 30%">Qty</th>
                            <th class="text-right"  style="width: 25%">Price</th>
                            <th class="text-right"  style="width: 5%"></th>
                        </tr>
                    </thead>
                    <!--end::Cart Header-->
                    <tbody>
                        <?php $subTotal = 0; ?>

                        @if (isset($cart->cartItems))
                            @foreach ($cart->cartItems as $item)
                                <tr class="item-wrapper" data-price="{{ $item->medicine->item_price }}"  data-cartitem="{{ $item->id }}">
                                    <td class="d-flex align-items-center">
                                        <a href="{{ route('medicines.show', [$item->medicine->id]) }}" class="text-dark text-hover-primary jquery-product-name">
                                            {{ $item->medicine->name }}
                                        </a>
                                    </td>
                                    <td class="text-center align-middle qty-wrapper">
                                        <button class="btn btn-xs btn-light-success btn-icon mr-2 jquery-cart-qty-decrease" data-element="button" data-medicine="{{ $item->medicine_id }}">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </button>
                                        <span class="mr-2 font-weight-bolder">
                                            <input type="text" value="{{ $item->quantity }}" style="width: 30px;" class="text-center jquery-qty-input" data-element="input" data-cartitem="{{ $item->id }}" data-medicine="{{ $item->medicine_id }}" />
                                        </span>
                                        <button class="btn btn-xs btn-light-success btn-icon jquery-cart-qty-increase" data-element="button" data-medicine="{{ $item->medicine_id }}">
                                            <i class="ki ki-plus icon-xs"></i>
                                        </button>
                                    </td>
                                    <td class="text-right align-middle font-weight-bolder">
                                        <span class="jquery-cart-total-price">
                                            @money($item->quantity * $item->medicine->item_price ?? 0, 'PHP')
                                            @php $subTotal = $subTotal + ($item->quantity * $item->medicine->item_price); @endphp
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
                            <td class="font-weight-bolder font-size-h4 text-left border-bottom-0" colspan="2">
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
                                <td class="font-weight-bolder font-size-h4 text-left border-0" colspan="2">Vat Amount</td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">@money(($subTotal * 0.12) ?? 0, 'PHP')</td>
                            </tr>
                        @endif

                        <tr>
                            <td class="font-weight-bolder font-size-h4 text-left border-0" colspan="2">Total Sales</td>
                            <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">
                                @if(env('VATABLE') == 1)
                                    @money(($subTotal + ($subTotal * 0.12)) ?? 0, 'PHP')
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
                <h5 class="modal-title" id="exampleModalLabel">Checkout</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body jquery-modal-body">
                <div class="form-group">
                    <label for="paymentType">Payment Type <span class="text-danger">*</span></label>
                    <select class="form-control" id="paymentType" name="payment_type">
                        @foreach($cartPaymentTypes as $paymentType)
                            <option value="{{ $paymentType }}">{{ $paymentType }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group cash-form-wrapper">
                    <label>Cash Received <span class="text-danger">*</span></label>
                    <input type="text" class="form-control jquery-cash" id="cash" name="cash" placeholder="Enter cash received" value=""/>
                </div>

                <div class="form-group">
                    <label>Total Payment</label>
                    <p class="form-control-plaintext font-weight-bold p-0">Php <span class="jquery-payable">00.00</span></p>
                </div>

                <div class="form-group cash-form-wrapper">
                    <label>Change</label>
                    <p class="form-control-plaintext font-weight-bold p-0">Php <span class="jquery-change">00.00</span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold jquery-checkout" data-route="{{ route('cart.charge', $cart->id) }}">Charge</button>
            </div>
        </div>
    </div>
</div>
