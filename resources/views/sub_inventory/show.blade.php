@extends('layouts.admin')

@section('title', 'Show Subinventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('subInventories.index') }}" class="text-primary">Sub Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Sub Inventory Details</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">Subinventory Details</h3>
            </div>
        </div>

        <div class="card-body">
            {{-- <div class="row justify-content-end">
                <div class="w-100">
                    <form action="{{ route(request()->route()->getName(), request()->route()->parameters()) }}" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchSubInventory" value="{{ request()->searchSubInventory }}" placeholder="Search for..."/>

                                @foreach(request()->route()->parameters() as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach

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
                        @if($carts->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Reference Number</th>
                                        <th>Customer</th>
                                        <th>Quantity</th>
                                        @if(env('VATABLE'))
                                            <th>Vatable Sales</th>
                                            <th>Vat Amount</th>
                                        @else
                                            <th>Gross Sales</th>
                                        @endif
                                        <th>Total Sales</th>
                                        <th>Trucking State</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($carts as $cart)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($cart->reference_number, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cart->reference_number }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($cart->customer)
                                                                {{ $cart->customer->personnel_name }}
                                                            @else
                                                                No Customer
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cart->quantity }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cart->vatable_sales ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            @if(env('VATABLE'))
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cart->vat_amount ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endif

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cart->total_sales ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cart->trucking_state }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <a href="{{ route('subInventories.cart', [$subInventory->id, $cart->id]) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->
                        @endif

                        @if(method_exists($carts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $carts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
