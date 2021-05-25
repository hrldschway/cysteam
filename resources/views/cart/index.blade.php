@extends('layouts.admin_noside')

@section('title', 'Create Shelve')

@section('content')

@if ($draftCarts)
    <div class="row">
        <div class="col-md-12 mb-5">
            @foreach($draftCarts as $draftCart)
                <a href="{{ route('pos.index', ['cart_id' => $draftCart->id]) }}" class="btn btn-secondary btn-success m-2">
                    <i class="lg-flaticon-shopping-basket"></i>
                    <b>
                    (#{{ $draftCart->id }}) {{ $draftCart->customer->company }} - {{ $draftCart->customer->personnel_name }}</b>
                    by {{ $draftCart->user->name }}
                </a>

                <form class="d-inline" action="{{ route('cart.removeDraftCart', ['cart' => $draftCart->id]) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-clean btn-icon mr-5" type="submit">
                        <i class="la la-close"></i>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@endif

<div class="row">
    <livewire:filter-item-by-brand :cartId="$cart->id" />

    <div class="col-md-6">
        <div class="card card-custom gutter-b">
            <!--begin::Header-->
            <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
                <h3 class="card-title align-items-start flex-column mb-0 p-0">
                    <span class="card-label font-weight-bolder text-dark mb-0">Customer</span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body p-0">
                <div class="p-5">
                    <div class="form-group d-flex flex-row justify-content-center">
                        <select class="jquery-select2-customer col-md-10" name="param">
                            @if (!$cart->customer_id)
                                <option value=""></option>
                            @endif

                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @if ($customer->id == $cart->customer_id) selected @endif @if(session('customerId') && session('customerId') == $customer->id) selected @endif >{{ $customer->company }} ({{ $customer->personnel_name ?? $customer->extension_name }})</option>
                            @endforeach
                        </select>

                        <a href="{{ route('customers.create', [request()->session()->flash('from', request()->route()->getName())]) }}" class="ml-4 btn-sm btn-light font-weight-bolder">
                            <i class="icon-xl la la-plus float-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="basket-wrapper" id="cart">
            @include('cart.basket')
        </div>
    </div>

</div>
@endsection
