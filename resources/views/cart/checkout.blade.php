@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')

<form method="POST" action="{{ route('cart.complete', $cart->id) }}">
    @csrf

    <div class="row mb-5">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary font-weight-bold font-size-h6 px-10 py-4 mr-2 float-right">
                <i class="fas fa-wallet"></i> Complete
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom gutter-b">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column mb-2">
                        <span class="card-label font-weight-bolder text-dark mb-1 font-size-h5">{{ $cart->customer->company }}</span>
                        <span class="text-muted mt-2 font-weight-bold font-size-sm">Customer</span>
                    </h3>
                </div>
                <!--begin::Body-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <!--begin::Cart Header-->
                            <thead>
                                <tr>
                                    <th style="width: 40%">Item</th>
                                    <th class="text-center" style="width: 30%">Qty</th>
                                    <th class="text-right"  style="width: 30%">Price</th>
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
                                            <span class="mr-2 font-weight-bolder">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td class="text-right align-middle font-weight-bolder">
                                            <span class="jquery-cart-total-price">
                                                ₱{{ number_format($item->quantity * $item->medicine->item_price, 2) }}
            
                                                <?php $subTotal = $subTotal + ($item->quantity * $item->medicine->item_price); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endif
            
                                <tr>
                                    <td></td>
                                    <td class="font-weight-bolder text-right">Subtotal</td>
                                    <td class="font-weight-bolder text-right">₱{{ number_format($subTotal, 2) }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="font-weight-bolder text-right">Discount</td>
                                    <td class="font-weight-bolder text-right">₱{{ number_format($subTotal, 2) }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="font-weight-bolder font-size-h4 text-right">Total Payment</td>
                                    <td class="font-weight-bolder font-size-h4 text-right">₱{{ number_format($subTotal, 2) }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end::Body-->
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <!--begin::Form-->
                <div class="card-body">
                    <div class="form-group">
                        <label for="paymentType">Payment Type <span class="text-danger">*</span></label>
                        <select class="form-control" id="paymentType" name="payment_type">
                            <option>Cash</option>
                            <option>Credit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Cash Received <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="cash" placeholder="Enter Cash received"/>
                    </div>

                    <div class="form-group">
                        <label>Discount </label>
                        <input type="text" class="form-control" name="discount" placeholder="0.00"/>
                    </div>

                    <div class="form-group">
                        <label>Change</label>
                        <p class="form-control-plaintext text-muted">Php 0.00</p>
                    </div>
                </div>
                <!--end::Form-->
            </div>
        </div>
    </div>
</form>
@endsection
