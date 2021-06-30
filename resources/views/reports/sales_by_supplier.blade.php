@extends('layouts.admin')

@section('title', 'Salesman Sales')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Sales by Principal</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')

<div class="row">
    {{-- Total Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalSales, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales
                </span>
            </div>
        </div>
    </div>
    {{-- Total Sales --}}   
    {{-- Cost of Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalCostOfSales, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Cost of Sales
                </span>
            </div>
        </div>
    </div>
    {{-- Cost of Sales --}} 
    {{-- Discount --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalDiscount, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Discount
                </span>
            </div>
        </div>
    </div>
    {{-- Discount --}} 
    {{-- Gross Profit --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalGrossProfit, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Gross Profit
                </span>
            </div>
        </div>
    </div>
    {{-- Gross Profit --}}
    {{-- Vatable Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalVatableSales, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Vatable Sales
                </span>
            </div>
        </div>
    </div>
    {{-- Vatable Sales --}}
    {{-- Vat Amount --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money(round($totalVatAmount, 2) ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Vat Amount
                </span>
            </div>
        </div>
    </div>
    {{-- Vat Amount --}}
</div>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary font-weight-bolder m-2 float-right" href="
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
