@extends('layouts.admin')

@section('title', "Receipt's Details")

@section('content')
<!--begin::Card-->
<div class="card card-custom gutter-b">
    <div class="card-body p-0">
        <!-- begin: Invoice-->
        <div class="printme">
            <!-- begin: Invoice header-->
            <div class="row justify-content-center py-8 px-8 py-md-27 px-md-0">
                <div class="col-md-10">
                    <div class="d-flex justify-content-between pb-10 pb-md-20 flex-column flex-md-row">
                        <h1 class="display-4 font-weight-boldest mb-10">RECEIPT DETAILS</h1>
                        <div class="d-flex flex-column align-items-md-end px-0">
                            <span class=" d-flex flex-column align-items-md-end opacity-70">
                                <span>Princemark Drugmark</span>
                                <span>Princemark Drugmark Business Address</span>
                            </span>
                        </div>
                    </div>
                    <div class="border-bottom w-100"></div>
                    <div class="d-flex justify-content-between pt-6">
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
                            <span class="opacity-70">{{ $cart->customer ? $cart->customer->company : "" }} <br /> {{ $cart->customer ? $cart->customer->address : "" }}</span>
                        </div>
                    </div>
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
                                    <th class="text-right font-weight-bold text-muted text-uppercase"> Qty</th>
                                    <th class="text-right font-weight-bold text-muted text-uppercase"> Unit Price</th>
                                    <th class="text-right pr-0 font-weight-bold text-muted text-uppercase"> Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart->cartItems as $cartItem)
                                <tr class="font-weight-boldest">
                                    <td class="pt-7 d-flex align-items-center">{{ $cartItem->medicine->name }}</td>
                                    <td class="text-right pt-7 align-middle">{{ $cartItem->quantity }}x</td>
                                    <td class="text-right pt-7 align-middle">Php {{ number_format($cartItem->price, 2) }}</td>
                                    <td class="pr-0 pt-7 text-right align-middle"> Php {{ number_format($cartItem->quantity * $cartItem->price, 2) }}</td>
                                </tr>
                                @endforeach
                                <tr class="font-weight-boldest">
                                    <td class="pt-0 pt-7 d-flex align-items-center"></td>
                                    <td class="text-right pt-7 align-middle"></td>
                                    <td class="text-right pt-7 align-middle">Vatable Sales</td>
                                    <td class="pr-0 pt-7 text-right align-middle"> Php {{ number_format($cart->vatable_sales, 2) }}</td>
                                </tr>
                                <tr class="font-weight-boldest border-0">
                                    <td class="border-0 pt-0 pt-7 d-flex align-items-center"></td>
                                    <td class="border-0 text-right pt-7 align-middle"></td>
                                    <td class="border-0 text-right pt-7 align-middle">Vat Amount</td>
                                    <td class="border-0 pr-0 pt-7 text-right align-middle"> Php {{ number_format($cart->vat_amount, 2) }}</td>
                                </tr>
                                <tr class="font-weight-boldest border-0">
                                    <td class="border-0 border-0 pt-0 pt-7 d-flex align-items-center"></td>
                                    <td class="border-0 text-right pt-7 align-middle"></td>
                                    <td class="border-0 text-right pt-7 align-middle">Discount</td>
                                    <td class="border-0 pr-0 pt-7 text-right align-middle"> Php {{ number_format($cart->discount, 2) }}</td>
                                </tr>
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
                                    <th class="font-weight-bold text-muted  text-uppercase text-right">TOTAL PAID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="font-weight-bolder">
                                    <td>{{ $cart->payment_type }}</td>
                                    <td>Success</td>
                                    <td>{{ $cart->created_at }}</td>
                                    <td class="text-primary font-size-h3 font-weight-boldest text-right">Php {{ $cart->gross_sales }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end: Invoice footer-->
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
