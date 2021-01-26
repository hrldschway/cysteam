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
                        <h1 class="display-4 font-weight-boldest mb-10">Collection Receipt</h1>
                        <div class="d-flex flex-column align-items-md-end px-0">
                            <span class=" d-flex flex-column align-items-md-end opacity-70">
                                <span>
                                    <img src="{{ env('COMPANY_LOGO') }}" style="height: 50px"alt="">
                                </span>
                                <span>{{ env('COMPANY') }}</span>
                                <span>{{ env('COMPANY_ADDRESS') }}</span>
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
                        Received from <span class="font-weight-bolder text-underline"><u>{{ $collection->customer->company }}</u></span> with TIN <span class="font-weight-bolder"><u>{{ $collection->customer->tin }}</u></span> and address at <span class="font-weight-bolder"><u>{{ $collection->customer->address }}</u></span>, 
                        engaged in the busines style of <span class="font-weight-bolder"><u>{{ $collection->business_style }}</u></span>
                        the sum of <span class="font-weight-bolder"><u>{{ $collection->amount_to_words }}</u></span> (<span class="font-weight-bolder"><u>Php {{ $collection->amount }}</u></span>)
                        in 
                        @if ($collection->is_full) 
                            <span class="font-weight-bolder">full</span>
                        @else
                            <span class="font-weight-bolder">partial</span>
                        @endif
                        payment of <span class="font-weight-bolder"><u>{{ $collection->payment_for }}</u></span>.
                    </div>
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
