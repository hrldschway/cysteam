@extends('layouts.admin')

@section('title', "Receipt's Details")

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $payment->customer->id) }}" class="text-primary">Statement of Accounts</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payment Receipt</a>
    </li>
</div>
@endsection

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
                        <h1 class="display-4 font-weight-boldest mb-10">Payment Receipt</h1>
                        <div class="d-flex flex-column align-items-md-end px-0">
                            <span class=" d-flex flex-column align-items-md-end opacity-70">
                                <span>
                                    <img src="{{ config('company.logo') }}" style="height: 50px" alt="">
                                </span>
                                <span>{{ companyDetails('NAME') }}</span>
                                <span>{{ companyDetails('ADDRESS') }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end: Invoice header-->

            <!-- begin: Invoice body-->
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card-body pt-3 font-size-h6 font-weight-normal text-dark-50">
                        Received from <span class="font-weight-bolder text-underline"><u>{{ $payment->customer->company }}</u></span> with TIN <span class="font-weight-bolder"><u>{{ $payment->customer->tin }}</u></span> and address at <span class="font-weight-bolder"><u>{{ $payment->customer->address }}</u></span>, 
                        engaged in the busines style of <span class="font-weight-bolder"><u>{{ $payment->business_style }}</u></span>
                        the sum of <span class="font-weight-bolder"><u>{{ $payment->amount_to_words }}</u></span> (<span class="font-weight-bolder"><u>Php {{ $payment->amount }}</u></span>)
                        in 
                        @if ($payment->is_full) 
                            <span class="font-weight-bolder">full</span>
                        @else
                            <span class="font-weight-bolder">partial</span>
                        @endif
                        payment of <span class="font-weight-bolder"><u>{{ $payment->payment_for }}</u></span>.
                    </div>

                    @if ($payment->payment_type == 'Check')
                        <div class="d-flex flex-column font-size-h6 font-weight-normal text-dark-50 ml-10">
                            <span class="font-weight-bolder">Bank Details</span>
                            <span>Bank Name:  <span class="font-weight-bolder">{{ $payment->bank }}</span></span>
                            <span>Check Number:  <span class="font-weight-bolder">{{ $payment->check_number }}</span></span>
                        </div>
                    @endif
                </div>
            </div>
            <!-- end: Invoice body-->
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