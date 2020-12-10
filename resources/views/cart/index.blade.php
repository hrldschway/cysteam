@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')

{{-- <div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">

            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filter</h5>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div> --}}

                {{-- @foreach($paginatedLabels as $paginatedLabel)
                    <a href="{{ route('pos.index'), 'labelsPage' => $paginatedLabels->currentPage()]) }}" class="@if($label == $paginatedLabel) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                        {{ $paginatedLabel }}
                    </a>
                @endforeach --}}

                {{-- <div class="mt-4">{{ $paginatedLabels->appends(['labelsPage' => $paginatedLabels->currentPage()])->links() }}</div> --}}

        {{-- </div>
    </div>
</div> --}}

@if ($draftCarts)
<div class="row">
    <div class="col-md-12 mb-5">
        @foreach($draftCarts as $draftCart)
            <a href="{{ route('pos.index', ['cart_id' => $draftCart->id]) }}" class="btn btn-secondary btn-success m-2">
                <i class="flaticon-shopping-basket"></i>
                {{ $draftCart->customer->company }} (#{{ $draftCart->id }})
            </a>
        @endforeach
    </div>
</div>
@endif


@error('reference_number')
    <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
    </span>
@enderror

<div class="form-group d-flex flex-row justify-content-between align-items-center d-lg-none d-sm-block">
    <div class="input-group mr-2">
        <input type="text" class="form-control" name="reference_number" placeholder="Type Reference Number">
        <div class="input-group-append">
            <button class="btn btn-primary h-12" type="submit"><i class="flaticon-search"></i> Find</button>
        </div>
    </div>
    <a href="#cart" target="_self"><i class="flaticon-shopping-basket color-warning" style="font-size: 30px;">
    </i></a>
</div>

<div class="row">
    <div class="col-md-7 gutter-b">
        <div class="card">
            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="w-100">
                        <form action="" method="GET">
                            <div class="form-group">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="searchMedicine" placeholder="Search for..."/>

                                    <div class="input-group-append">
                                        <button class="btn btn-secondary" type="submit">Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row">
                    @foreach ($medicines as $medicine)
                        <div class="col-md-4">
                            <div class="d-flex mb-10">
                                <div class="symbol symbol-50 symbol-2by3 flex-shrink-0 mr-2">
                                    <div class="d-flex flex-column">
                                        <div class="symbol-label mb-3"
                                            style="background-image: url(@if($medicine->thumbnails()->first()) {{ Storage::url($medicine->thumbnails()->first()->id . '/conversions/thumbnail/' . $medicine->thumbnails()->first()->file_name) }} @else {{ asset('images/no_image.png') }} @endif)">
                                        </div>
                                        <a href="#" class="btn btn-light-primary font-weight-bolder py-2 font-size-sm jquery-add-to-cart" data-medicine="{{ $medicine->id }}"><i class="ki ki-plus icon-xs"></i> Cart</a>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 my-lg-0 m-1 pr-1">
                                    <a href="{{ route('medicines.show', [$medicine->id]) }}"
                                        class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
                                        {{ $medicine->name }}
                                    </a>
                                    <span class="text-muted font-weight-bold font-size-lg">
                                        <span class="text-dark-75">@money($medicine->item_price ?? 0, 'PHP')</span>
                                    </span>
                                    <span class="text-muted font-size-sm mb-3">
                                        Qty: {{ $medicine->inventories->sum('quantity') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center"></div>
            </div>
            @if(method_exists($medicines, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $medicines->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-5">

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
                                <option value="{{ $customer->id }}" @if ($customer->id == $cart->customer_id) selected @endif>{{ $customer->company }}</option>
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
