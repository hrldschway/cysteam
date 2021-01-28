@extends('layouts.admin')

@section('title', 'Show Subinventory')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Subinventory Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('subInventories.edit', $subInventory->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('subInventories.destroy', $subInventory->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Subinventory Name</span>
                                </td>
                                <td>
                                    {{ $subInventory->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer Name</span>
                                </td>
                                <td>
                                    {{ $subInventory->customer->personnel_name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer Company</span>
                                </td>
                                <td>
                                    {{ $subInventory->customer->company }} 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item
            </h3>
        </div>
    </div>

    <div class="card-body">
        {{-- <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchItem" value="{{ request()->searchItem }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> --}}

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    {{-- @if($items->isNotEmpty()) --}}
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Item</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carts as $cart)
                                    <tr>
                                        @foreach ($cart->cartItems as $cartItem)
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($cartItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center"  style="height: 60px" alt="{{ $cartItem->item->name }} image.">
                                                    @else
                                                        <div class="symbol symbol-60 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            <a href="{{ route('items.show', $cartItem->item->id) }}">{{ $cartItem->item->name }}</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cartItem->quantity }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    {{-- @endif --}}

                    {{-- @if(method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
