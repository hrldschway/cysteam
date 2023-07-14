@extends('layouts.admin_noside')

@section('title', 'Supplier Report')

@section('showDateFilter', true)

@section('content')
    <div class="col-md-12">
        <div class="row gutter-b">
            <div class="col-xl-6">
                <div class="card">
                    <div class="pt-3 px-5 border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mt-2">
                            <span class="font-weight-bolder text-dark">Popular Items</span>
                        </h5>
                        <a href="{{ route('supplierReports.nkaViewAllItems', ['filter' => request()->filter, 'start' => request()->start,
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
                                    <th>UOM</th>
                                    <th class="text-right">Quantity</th>
                                </thead>
                                @foreach ($popularItems as $popularItem)
                                    <tr>
                                        <td class="mr-2 border-top-0">
                                            {{ $popularItem->number }}
                                        </td>
                                        <td class="mr-2 border-top-0">
                                            <span class="text-md text-dark-75">{{ $popularItem->name }}</span>
                                        </td>
                    
                                        <td class="border-top-0">
                                            <span> {{ $popularItem->unit_of_measurement }}</span>
                                        </td>
                    
                                        <td class="border-top-0 text-right">
                                            <span> {{ number_format($popularItem->quantity,2) }}</span>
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
                        <a href="{{ route('supplierReports.nkaViewAllItems', ['filter' => request()->filter, 'start' => request()->start,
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
                                    <th>UOM</th>
                                    <th class="text-right">Quantity</th>
                                </thead>
                                @foreach ($unpopularItems as $unpopularItem)
                                    <tr>
                                        <td class="mr-2 border-top-0">
                                            {{ $unpopularItem->number }}
                                        </td>
                                        <td class="mr-2 border-top-0">
                                            <span class="text-md text-dark-75">{{ $unpopularItem->name }}</span>
                                        </td>
                    
                                        <td class="border-top-0">
                                            <span> {{ $unpopularItem->unit_of_measurement }}</span>
                                        </td>
                    
                                        <td class="border-top-0 text-right">
                                            <span> {{ number_format($unpopularItem->quantity,2) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top 10 Customers
                </h3>
            </div>

            <div class="card-toolbar">
                <a href="{{ route('supplierReports.nkaViewAllCustomers', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end]) }}" class="text-success font-weight-bold ml-5">VIEW ALL</a>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            {{ $customer->number }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45 symbol-light-success mr-3">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($customer->name) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $customer->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($customer->total_amount ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $customers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top 10 Categories
                </h3>
            </div>

            <div class="card-toolbar">
                <a href="{{ route('supplierReports.nkaViewAllCategories', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end]) }}" class="text-success font-weight-bold ml-5">VIEW ALL</a>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td>
                                            {{ $category->number }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45 symbol-light-success mr-3">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($category->name) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $category->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($category->total_sales ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($categories, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $categories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top 10 Areas
                </h3>
            </div>

            <div class="card-toolbar">
                <a href="{{ route('supplierReports.nkaViewAllAreas', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end]) }}" class="text-success font-weight-bold ml-5">VIEW ALL</a>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($municipalities as $municipality)
                                    <tr>
                                        <td>
                                            {{ $municipality->number }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45 symbol-light-success mr-3">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($municipality->name) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $municipality->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($municipality->total_amount ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($municipalities, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $municipalities->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection