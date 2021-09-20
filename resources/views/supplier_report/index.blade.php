@extends('layouts.admin_noside')

@section('title', 'Supplier Report')

@section('showDateFilter', true)

@section('content')
<div>
    <div>
        <div class="row">
            {{-- Items --}}
            <div class="col-xl-3">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            {{-- {{ round($totalCartItems->quantity, 3) }} --}} 600,00.00
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Total Sales
                        </span>
                    </div>
                </div>
            </div>
            {{-- Items --}}
            {{-- Quantity --}}
            <div class="col-xl-3">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            {{-- {{ round($totalCartItems->quantity, 3) }} --}} 600,00.00
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Cost of Sales
                        </span>
                    </div>
                </div>
            </div>
            {{-- Quantity --}}
            {{-- Cost of Sales --}}
            <div class="col-xl-3">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            {{-- @money($totalCartItems->cost_of_sales ?? 0, 'PHP') --}} 400,000.00
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Discount
                        </span>
                    </div>
                </div>
            </div>
            {{-- Cost of Sales --}}
            {{-- Gross Profit --}}
            <div class="col-xl-3">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            {{-- @money($totalCartItems->gross_profit ?? 0, 'PHP') --}} 100,000.00
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Gross Profit
                        </span>
                    </div>
                </div>
            </div>
            {{-- Gross Profit --}}
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Sales by Area</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <div>
                    <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="list-4-tab" data-toggle="tab" href="#list-5" role="tab"
                                aria-controls="list-4" aria-selected="false">List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" id="chart-4-tab" data-toggle="tab" href="#chart-5" role="tab"
                                aria-controls="chart-4" aria-selected="true">Graph</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-5">
                        <div class="row px-10">
                            <div class="col-md-12 table-responsive">
                                {{-- @if($expenseDistributions->isNotEmpty()) --}}
                                    <!--begin: Datatable-->
                                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                        <thead>
                                            <tr class="d-flex border-bottom justify-content-between">
                                                <th class="border-0">Area</th>
                                                <th class="border-0">Amount</th> 
                                            </tr>
                                        </thead>
            
                                        <tbody>
                                            {{-- @foreach($expenseDistributions as $expenseDistribution) --}}
                                            <tr class="d-flex align-items-center justify-content-between">
                                                <td class="d-flex align-items-center p-1 border-bottom-0">
                                                    {{-- @if ($expenseDistribution->accountTitle) --}}
                                                    <div class="symbol symbol-30 mr-3 symbol-light-success">
                                                        <div class="symbol-label">
                                                            {{-- {{ strToUpper(substr($expenseDistribution->accountTitle->name, 0, 3)) }} --}}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        {{-- <span
                                                            class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $expenseDistribution->accountTitle->name}}</span> --}}
                                                    </div>
                                                    {{-- @endif --}}
                                                </td>
                                                <td class="p-1 border-bottom-0">
                                                    <div class=" font-weight-bold text-dark-50 font-size-base">
                                                        {{-- @money($expenseDistribution->amount ?? 0, 'PHP') --}}
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- @endforeach --}}
                                        </tbody>
                                    </table>
                                {{-- @endif --}}
            
                                {{-- @if(method_exists($expenseDistributions, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $expenseDistributions->links() }}
                                    </div>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-5">
                        <div id="expenses_report_chart" style="height: 280px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Sales by Channel</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <div>
                    <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="list-4-tab" data-toggle="tab" href="#list-6" role="tab"
                                aria-controls="list-4" aria-selected="false">List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" id="chart-4-tab" data-toggle="tab" href="#chart-6" role="tab"
                                aria-controls="chart-4" aria-selected="true">Graph</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-6">
                        <div class="row px-10">
                            <div class="col-md-12 table-responsive">
                                {{-- @if($expenseDistributions->isNotEmpty()) --}}
                                    <!--begin: Datatable-->
                                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                        <thead>
                                            <tr class="d-flex border-bottom justify-content-between">
                                                <th class="border-0">Channel</th>
                                                <th class="border-0">Amount</th> 
                                            </tr>
                                        </thead>
            
                                        <tbody>
                                            {{-- @foreach($expenseDistributions as $expenseDistribution) --}}
                                            <tr class="d-flex align-items-center justify-content-between">
                                                <td class="d-flex align-items-center p-1 border-bottom-0">
                                                    {{-- @if ($expenseDistribution->accountTitle) --}}
                                                    <div class="symbol symbol-30 mr-3 symbol-light-success">
                                                        <div class="symbol-label">
                                                            {{-- {{ strToUpper(substr($expenseDistribution->accountTitle->name, 0, 3)) }} --}}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        {{-- <span --}}
                                                            {{-- class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $expenseDistribution->accountTitle->name}}</span> --}}
                                                    </div>
                                                    {{-- @endif --}}
                                                </td>
                                                <td class="p-1 border-bottom-0">
                                                    <div class=" font-weight-bold text-dark-50 font-size-base">
                                                        {{-- @money($expenseDistribution->amount ?? 0, 'PHP') --}}
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- @endforeach --}}
                                        </tbody>
                                    </table>
                                {{-- @endif --}}
            
                                {{-- @if(method_exists($expenseDistributions, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $expenseDistributions->links() }}
                                    </div>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-6">
                        <div id="expenses_report_chart" style="height: 280px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end">
        <a class="btn btn-primary m-2 float-right" href="#">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sales By Item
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
                    <div class="col-md-12 table-responsive">
                        {{-- @if($cartItems->isNotEmpty()) --}}
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                <thead>
                                    <tr>
                                        <th style="width: 25%;">Item</th>
                                        <th>Quantity</th>
                                        <th>Item Price</th>
                                        <th>Total Sales</th>
                                        <th>Cost of Sale</th>
                                        <th>Discount</th>
                                        <th>Gross Profit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- @foreach($cartItems as $cartItem) --}}
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{-- @if ($cartItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" 
                                                            style="height: 60px" alt="{{ $cartItem->item->name }} image.">
                                                    @else
                                                        <div class="symbol symbol-60 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif --}}

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            {{-- <a href="{{ route('items.show', $cartItem->item->id) }}">{{ $cartItem->item->name }}</a> --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- {{ $cartItem->quantity }} --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- @money($cartItem->item->vatable_price ?? 0, 'PHP')  --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- @money(applyTax($cartItem->price, true) 
                                                                * $cartItem->quantity ?? 0, 'PHP')  --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- @money($cartItem->cost_of_sales ?? 0, 'PHP') --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- @money($cartItem->item_discount ?? 0, 'PHP') --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{-- @money($cartItem->gross_profit ?? 0, 'PHP') --}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-inline-flex">
                                                    <a href="#" class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    {{-- @endforeach --}}
                                </tbody>
                            </table>
                        {{-- @endif --}}

                        {{-- @if(method_exists($cartItems, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $cartItems->links() }}
                            </div>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const chart1 = new Chartisan({
        el: '#sales_by_area_of_supplier',
        url:  'https://chartisan.dev/chart/example.json',
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });
</script>
@endsection