@extends('layouts.admin_noside')

@section('title', 'Supplier Report')

@section('showDateFilter', true)

@section('content')
<div>
    <div class="row">
        {{-- Total Sales --}}
        <div class="col-xl-6">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalCartItems->total_amount ?? 0, 'PHP')  
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Sales
                    </span>
                </div>
            </div>
        </div>
        {{-- Total Sales --}}

        {{-- Discount --}}
        <div class="col-xl-6">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalCartItems->item_discount ?? 0, 'PHP') 
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Discount
                    </span>
                </div>
            </div>
        </div>
        {{-- Discount --}}
    </div>
    <div class="row gutter-b">
        <div class="col-xl-6">
            <div class="card">
                <div class="pt-3 px-5 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mt-2">
                        <span class="font-weight-bolder text-dark">Popular Items</span>
                    </h5>
                    <a href="{{ route('supplierReports.viewAllItems', ['filter' => request()->filter, 'start' => request()->start,
                        'end' => request()->end, 'orderBy' => 'desc']) }}" class="text-success font-weight-bold">
                        VIEW ALL
                    </a>
                </div>
                <div class="px-2">
                    <table class="table border-bottom-0">
                        <tbody>
                            <thead>
                                <th>Rank</th>
                                <th>Item</th>
                                <th class="text-center">UOM</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-right">Sales</th>
                            </thead>
                            @foreach ($popularItems as $popularItem)
                            <tr>
                                <td class="border-top-0">
                                    {{ $popularItem->number }}
                                </td>
                                <td class="border-top-0">
                                    <span class="text-md text-dark-75">{{ $popularItem->name }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>{{ $popularItem->unit_of_measurement }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>{{ number_format($popularItem->quantity, 2) }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>@money($popularItem->total_sales, 'PHP')</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
            
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="pt-3 px-5 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mt-2">
                        <span class="font-weight-bolder text-dark">Unpopular Items</span>
                    </h5>
                    <a href="{{ route('supplierReports.viewAllItems', ['filter' => request()->filter, 'start' => request()->start,
                        'end' => request()->end, 'orderBy' => 'asc']) }}" class="text-success font-weight-bold">
                        VIEW ALL
                    </a>
                </div>
                <div class="px-2">
                    <table class="table border-bottom-0">
                        <tbody>
                            <thead>
                                <th>Rank</th>
                                <th>Item</th>
                                <th class="text-center">UOM</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-right">Sales</th>
                            </thead>
                            @foreach ($unpopularItems as $unpopularItem)
                            <tr>
                                <td class="border-top-0">
                                    {{ $unpopularItem->number }}
                                </td>
                                <td class="border-top-0">
                                    <span class="text-md text-dark-75">{{ $unpopularItem->name }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>{{ $unpopularItem->unit_of_measurement }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>{{ number_format($unpopularItem->quantity, 2) }}</span>
                                </td>
            
                                <td class="border-top-0">
                                    <span>@money($unpopularItem->total_sales, 'PHP')</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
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
                    <div class="d-flex justify-content-end">
                        <a class="btn btn-sm btn-primary m-auto float-right" href="{{ route('supplierReports.exportSupplierArea', 
                        ['start'=> request()->input('start') , 'end'=> request()->input('end') ]) }}">
                            <i class="icon-md la la-upload"></i> Export
                        </a>
                    </div>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-5">
                    <div id="sales_by_area_of_supplier" style="height: 300px;"></div>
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
                    <div class="d-flex justify-content-end">
                        <a class="btn btn-sm btn-primary m-auto float-right" href="{{ route('supplierReports.exportSupplierChannel', 
                        ['start'=> request()->input('start') , 'end'=> request()->input('end') ]) }}">
                            <i class="icon-md la la-upload"></i> Export
                        </a>
                    </div>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-6">
                    <div id="sales_by_channel_of_supplier" style="height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('supplier_report.customer')
@include('supplier_report.categories')
@endsection

@push('scripts')
<script>
    const chart = new Chartisan({
            el: '#sales_by_area_of_supplier',
            url: "@chart('sales_by_area_of_supplier')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE', '#FFC8A2', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9',
            '#FCB9AA', '#FFDBCC', '#ECEAE4', '#A2E1DB', '#55CBCD'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
    });

    const chart6 = new Chartisan({
        el: '#sales_by_channel_of_supplier',
        url: "@chart('sales_by_channel_of_supplier')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#55CBCD', '#A2E1DB', '#ECEAE4', '#FFDBCC', '#FCB9AA', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9', '#FFC8A2', '#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });
</script>
@endpush