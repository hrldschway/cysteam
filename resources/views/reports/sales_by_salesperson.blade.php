@extends('layouts.admin')

@section('title', 'Salesman Sales')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"></h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>

    </div>
</div>

<div class="row">
    {{-- Salespeople --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalSalespeopleCount }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    @if($totalSalespeopleCount > 1) Salespersons @else Salesperson @endif
                </span>
            </div>
        </div>
    </div>
    {{-- Salespeople --}}
    {{-- Total Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalSales ?? 0, 'PHP')</span>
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalCostOfSales ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Cost of Sales
                </span>
            </div>
        </div>
    </div>
    {{-- Cost of Sales --}} 
    {{-- Gross Profit --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalGrossProfit ?? 0, 'PHP')</span>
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalVatableSales ?? 0, 'PHP')</span>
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalVatAmount ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Vat Amount
                </span>
            </div>
        </div>
    </div>
    {{-- Vat Amount --}}
</div>

<!--begin::Card-->
<div class="card table-responsive card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Salesman Sales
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

                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="start" value="{{ request()->start }}">
                            <input type="hidden" name="end" value="{{ request()->end }}">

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
                                <th>Salesman Name</th>
                                <th>Total Sales</th>
                                <th>Cost Sales</th>
                                <th>Gross Profit</th>
                                <th>Vatable Sales</th>
                                <th>VAT Amount</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <td>
                                    <a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a>
                                </td>
                                <td>@money($user->salesperson_total_sales ?? 0, 'PHP')</td>
                                <td>@money($user->salesperson_cost_of_sales ?? 0, 'PHP')</td>
                                <td>@money($user->salesperson_gross_profit ?? 0, 'PHP')</td>
                                <td>@money($user->salesperson_vatable_sales ?? 0, 'PHP')</td>
                                <td>@money($user->salesperson_vat_amount ?? 0, 'PHP')</td>
                                <td>
                                    <a href="{{ route('reports.salesBySalespersonDetails',
                                     [$user->id,
                                     'filter' => $filter,
                                     'start' => request()->start,
                                     'end' => request()->end]) }}" 
                                     class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-eye"></i>
                                    </a>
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
