@extends('layouts.admin')

@section('title', 'Sales By Label')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('reports.salesBySalesperson', $user->id) }}" class="text-primary">Salesman Sales</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Salesman Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    {{-- Salespeople --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalTransactions }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    @if($totalTransactions > 1) Transactions @else Transaction @endif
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


<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Salesman  Details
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
                <div class="col-md-12">
                    {{-- @if($users->isNotEmpty()) --}}
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Receipt no.</th>
                                    <th>SR/DR No.</th>
                                    <td>Customer</td>
                                    <th>Date</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carts as $cart)
                                    <tr>
                                        <td>
                                            {{ $cart->reference_number }}
                                        </td>
                                        <td>
                                            @if ($cart->si_number)
                                                {{ $cart->si_number }}
                                            @elseif ($cart->dr_number)
                                                {{ $cart->dr_number }}
                                            @else
                                                No DR/SR No. attached
                                            @endif
                                        </td>
                                        <td>
                                            @if($cart->customer)
                                            <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer ? $cart->customer->company : "" }}</a>
                                            @endif
                                        </td>
                                        <td>{{ $cart->created_at }}</td>
                                        <td>@money($cart->total_sales ?? 0, 'PHP')</td>
                                        <td nowrap="">
                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="View details">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    {{-- @endif --}}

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
