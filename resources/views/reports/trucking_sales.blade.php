@extends('layouts.admin')

@section('title', 'Trucking Sales')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}" class="text-primary">Dashboard</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Trucking Sales</a>
</li>
@endsection

@section('content')

<!--begin::Card-->
<div class="card table-responsive card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Sales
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
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th class="text-left">Name</th>
                                <th class="text-left">Total Sales</th>
                                <th class="text-left">Cost of Sales</th>
                                <th class="text-left">Discount</th>
                                <th class="text-left">Gross Profit</th>
                                <th class="text-right"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($truckings as $trucking)
                            <tr>
                                <td class="text-left">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($trucking->name, 0, 3)) }}</div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                Trucking ID: {{ $trucking->id }}
                                            </span>
                                            <span class="text-muted font-weight-bold">
                                                {{ $trucking->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-left">
                                    @money($trucking->carts->sum('gross_amount') ?? 0, 'PHP')
                                </td>
                                <td class="text-left">
                                    @money($trucking->carts->sum('cost_of_sales') ?? 0, 'PHP')
                                </td>
                                <td class="text-left">
                                    @money($trucking->carts->sum('discount') + $trucking->carts->sum('total_item_discount') ?? 0, 'PHP')
                                </td>
                                <td class="text-left">
                                    @money($trucking->carts->sum('gross_profit') ?? 0, 'PHP')
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('reports.truckingSalesDetails', $trucking->id) }}" class="btn btn-sm btn-clean btn-icon" title="View details">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                    @if(method_exists($truckings, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $truckings->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
