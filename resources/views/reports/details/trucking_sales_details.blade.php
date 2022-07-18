@extends('layouts.admin')

@section('title', 'Trucking Sales')
@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('reports.truckingSales', $trucking->id) }}" class="text-primary">Trucking Sales</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Trucking Sales Details</a>
</li>
@endsection
@section('content')

<h3 class="mb-5" style="margin-top: -1rem">
    <a href="{{ route('truckings.show', $trucking->id) }}" class="font-weight-bolder text-dark-75 font-size-h3">{{ ucwords($trucking->name) }}</a>
     <span class="font-weight-bold text-dark-75 font-size-h3">Sales Report</span> 
</h3>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary float-right" href=" {{ route('reports.exportTruckingSalesDetails', $trucking->id) }}">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<div class="card card-custom mt-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Sales Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchQuery" value="{{ request()->searchQuery }}" placeholder="Search for..."/>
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
                    @if($carts->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Receipt no.</th>
                                    <th class="text-left">SR/DR No.</th>
                                    <th class="text-left">Customer</th>
                                    <th class="text-left">Total Sales</th>
                                    <th class="text-left">Cost of Sales</th>
                                    <th class="text-left">Discounts</th>
                                    <th class="text-left">Gross Profit</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carts as $cart)
                                    <tr>
                                        <td class="text-left">
                                            {{ $cart->reference_number }}
                                        </td>
                                        <td class="text-left">
                                            @if ($cart->si_number)
                                                {{ $cart->si_number }}
                                            @elseif ($cart->dr_number)
                                                {{ $cart->dr_number }}
                                            @else
                                                No DR/SR No. attached
                                            @endif
                                        </td>
                                        <td class="text-left">
                                            @if($cart->customer)
                                            <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer ? $cart->customer->company : "" }}</a>
                                            @endif
                                        </td>
                                        <td class="text-left">@money($cart->gross_amount ?? 0, 'PHP')</td>
                                        <td class="text-left">@money($cart->cost_of_sales ?? 0, 'PHP')</td>
                                        <td class="text-left">@money($cart->discount + $cart->total_item_discount ?? 0, 'PHP')</td>
                                        <td class="text-left">@money($cart->gross_profit ?? 0, 'PHP')</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
