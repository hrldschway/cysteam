@extends('layouts.admin')

@section('title', 'Salesman Sales')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
{{-- <div class="row"> --}}
    <div class="d-flex">
        <div class="col-xl-3">
            @include('reports.top_salesman')    
        </div>

        <div class="col-xl-3">
            @include('reports.sales_by_team')    
        </div>
        
        <div class="col-xl-6">
            <div class="row">
                {{-- Salespeople --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                {{ number_format($totalUsers->users) }}</span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                @if($totalUsers->users > 1) Salespersons @else Salesperson @endif
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Salespeople --}}
        
                {{-- Total Sales --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                @money($totalUsers->carts_total_sales ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted font-size-sm">
                                Total Sales
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Total Sales --}}
        
                {{-- Cost of Sales --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                @money($totalUsers->carts_cost_of_sales ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Cost of Sales
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Cost of Sales --}} 
                {{-- Gross Profit --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                @money($totalUsers->carts_gross_profit ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Gross Profit
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Gross Profit --}}
        
                {{-- Vatable Sales --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                @money($totalUsers->carts_vatable_sales ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Vatable Sales
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Vatable Sales --}}
        
                {{-- Vat Amount --}}
                <div class="col-xl-4">
                    <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                        <div class="card-body">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">
                                @money($totalUsers->carts_vat_amount ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Vat Amount
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Vat Amount --}}
            </div>
        </div>
        
    </div>
{{-- </div> --}}

<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="
    {{ route('reports.exportSalesBySalesperson', 
        ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<!--begin::Card-->
<div class="card table-responsive card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Sales by Salesperson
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

                            <input type="hidden" name="filter" value="{{ request()->filter }}">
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
                                <th>Salesperson</th>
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
                                    <td>@money($user->carts_total_sales ?? 0, 'PHP')</td>
                                    <td>@money($user->carts_cost_of_sales ?? 0, 'PHP')</td>
                                    <td>@money($user->carts_gross_profit ?? 0, 'PHP')</td>
                                    <td>@money($user->carts_vatable_sales ?? 0, 'PHP')</td>
                                    <td>@money($user->carts_vat_amount ?? 0, 'PHP')</td>
                                    <td>
                                        <a href="{{ route('reports.salesBySalespersonDetails',[
                                            $user->id, 'filter' => request()->filter, 
                                            'start' => request()->start, 'end' => request()->end]) }}" 
                                        class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                        
                    @if(method_exists($users, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
