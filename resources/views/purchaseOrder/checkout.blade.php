@extends('layouts.admin')

@section('title', 'Checkout Purchase Order')

@section('content')

<!--begin: Wizard Body-->
<div class="card card-custom card-shadowless rounded-top-0">
    <div class="card-body p-0">
        <div class="row justify-content-center py-8 px-8 py-lg-15 px-lg-10">
            <div class="col-xl-12 col-xxl-7">
                <!--begin: Wizard Form-->
                <form class="form mt-0 mt-lg-10" id="kt_form">

                    <!--begin: Wizard Step 3-->
                    <div class="pb-5" data-wizard-type="step-content">
                        <!--begin::Section-->
                        <h4 class="mb-10 font-weight-bold text-dark">{{ $purchaseOrder->name }}</h4>
                        
                        <h6 class="font-weight-bolder mb-3">
                            Personnel Name:
                        </h6>
                        <div class="text-dark-50 line-height-lg mb-3">
                            <span>{{ $purchaseOrder->customers->first()->personnel_name }}</span>
                        </div>

                        <h6 class="font-weight-bolder mb-3">
                            Address:
                        </h6>
                        <div class="text-dark-50 line-height-lg">
                            <div>{{ $purchaseOrder->customers->first()->address }}</div>
                        </div>
                        <div class="separator separator-dashed my-5"></div>
                        <!--end::Section-->

                        <!--begin::Section-->
                        <h6 class="font-weight-bolder mb-3">
                            Purchase Order Details:
                        </h6>
                        <div class="text-dark-50 line-height-lg">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="pl-0 font-weight-bold text-muted  text-uppercase">Ordered Items</th>
                                            <th class="text-right font-weight-bold text-muted text-uppercase">Qty</th>
                                            <th class="text-right font-weight-bold text-muted text-uppercase">Unit Price</th>
                                            <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchaseOrderItems as $item)
                                        <tr class="font-weight-boldest border-bottom-0">


                                            <td class="border-0 pl-0 pt-7 d-flex align-items-center">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-40 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ Str::upper(substr($item->medicine->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <span class="pl-4">{{ $item->medicine->name }}</span>
                                            </td>
                                            <td class="border-top-0 text-right pt-7 align-middle">{{ $item->quantity }}</td>
                                            <td class="border-top-0 text-right pt-7 align-middle">{{ $item->price }}</td>
                                            <td class="border-top-0 text-primary pr-0 pt-7 text-right align-middle">{{ $item->amount }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="2" class="border-0 pt-0"></td>
                                            <td class="border-0 pt-0 font-weight-bolder font-size-h5 text-right">Total</td>
                                            <td class="border-0 pt-0 font-weight-bolder font-size-h5 text-success text-right pr-0">PHP {{ number_format($total->total, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="separator separator-dashed my-5"></div>
                        <!--end::Section-->

                    </div>
                    <!--end: Wizard Step 3-->

                </form>
                <!--end: Wizard Form-->
            </div>
        </div>
    </div>
</div>
<!--end: Wizard Body-->

@endsection
