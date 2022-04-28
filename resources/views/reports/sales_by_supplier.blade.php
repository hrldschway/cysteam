@extends('layouts.admin')

@section('title', 'Salesman Sales')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')

<div class="row">
    {{-- Total Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalSales, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Sales
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Total Sales --}}   
    {{-- Cost of Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalCostOfSales, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Cost of Sales
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Cost of Sales --}} 
    {{-- Discount --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalDiscount, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Discount
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-tags text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Discount --}} 
    {{-- Gross Profit --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalGrossProfit, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Gross Profit
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-chart-line text-info icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Gross Profit --}}
    {{-- Vatable Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalVatableSales, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Vatable Sales
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-percentage text-danger icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Vatable Sales --}}
    {{-- Vat Amount --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money(round($totalVatAmount, 2) ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Vat Amount
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-calculator text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Vat Amount --}}
</div>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="
    {{ route('reports.exportSalesByPrincipal', 
        ['filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<!--begin::Card-->
<div class="card table-responsive card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Sales By Principal
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Principal</th>
                                <th>Total Sales</th>
                                <th>Cost of Sales</th>
                                <th>Discount</th>
                                <th>Gross Profit</th>
                                <th>Vatable Sales</th>
                                <th>Vat Amount</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($suppliers as $supplier)
                            <tr>
                                <td>
                                    <a href="{{ route('suppliers.show', $supplier->id) }}">{{ $supplier->name }}</a>
                                </td>
                                <td>@money(round($supplier->total_sales, 2) ?? 0, 'PHP')</td>
                                <td>@money(round($supplier->cost_of_sales, 2) ?? 0, 'PHP')</td>
                                <td>@money(round($supplier->discount, 2) ?? 0, 'PHP')</td>
                                <td>@money(round($supplier->gross_profit, 2) ?? 0, 'PHP')</td>
                                <td>@money(round($supplier->vatable_sales, 2) ?? 0, 'PHP')</td>
                                <td>@money(round($supplier->vat_amount, 2) ?? 0, 'PHP')</td>
                                <td>
                                    @if ($supplier->user)
                                        <a href="{{ route('reports.salesByPrincipalShow', [
                                            $supplier->id, 'filter' => request()->filter, 
                                            'start' => request()->start, 'end' => request()->end]) }}" 
                                            class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="View details">
                                            <i class="la la-eye"></i>
                                        </a>
                                    @else
                                        <div  
                                            class="btn btn-sm btn-clean btn-icon disabled" data-toggle="tooltip" title="Attach User to Supplier">
                                            <i class="la la-eye"></i>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
