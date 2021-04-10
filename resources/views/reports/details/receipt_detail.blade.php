@extends('layouts.admin_nobread')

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

    @if(env('DISTRIBUTOR_POS'))
        @include('reports.details.distributor')
    @else
        @include('reports.details.retailer')
    @endif
@endsection
