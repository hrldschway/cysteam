@extends('layouts.admin')

@section('title', 'Show Trucking')

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Info
            </h3>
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
                                    <span class="text-muted"> Reference Number</span>
                                </td>
                                <td>
                                    {{ $cart->reference_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Description</span>
                                </td>
                                <td>
                                    {{ $cart->description }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Cash</span>
                                </td>
                                <td>
                                    @money($cart->cash ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Change</span>
                                </td>
                                <td>
                                    @money($cart->change ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Discount</span>
                                </td>
                                <td>
                                    @money($cart->discount ?? 0, 'PHP')
                                </td>
                            </tr>

                            @if(env('VATABLE'))
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Vatable Sales</span>
                                    </td>
                                    <td>
                                        @money($cart->vatable_sales ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Vatable Amount</span>
                                    </td>
                                    <td>
                                        @money($cart->vat_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Gross Sales</span>
                                    </td>
                                    <td>
                                        @money($cart->vatable_sales ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endif

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Total Sales</span>
                                </td>
                                <td>
                                    @money($cart->total_sales ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Gross Profit</span>
                                </td>
                                <td>
                                    @money($cart->gross_profit ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Cost of Sales</span>
                                </td>
                                <td>
                                    @money($cart->cost_of_sales ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> State</span>
                                </td>
                                <td>
                                    {{ $cart->state }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Trucking State</span>
                                </td>
                                <td>
                                    {{ $cart->trucking_state }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Paid Status</span>
                                </td>
                                <td>
                                    @if($cart->is_paid)
                                        <i class="la la-check text-success"></i>
                                    @else
                                        <i class="la la-remove text-danger"></i>
                                    @endif
                                </td>
                            </tr>

                            @isset($cart->user)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> User</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a>
                                    </td>
                                </tr>
                            @endisset

                            @isset($cart->customer)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Customer</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer->personnel_name }}</a>
                                    </td>
                                </tr>
                            @endisset

                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

{{-- Cart Items table --}}
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">Cart Items</h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchCartItem" value="{{ request()->searchCartItem }}" placeholder="Search for..."/>

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-center">
                        <thead>
                            <tr>
                                <th class="text-left">Medicine</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cartItems as $cartItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($cartItem->medicine->name, 0, 3)) }}
                                                </div>
                                            </div>

                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->medicine->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $cartItem->quantity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Purchase Order Items table --}}

@endsection
