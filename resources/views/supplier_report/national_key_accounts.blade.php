@extends('layouts.admin_noside')

@section('title', 'Supplier Report')

@section('showDateFilter', true)

@section('content')
    <div class="col-md-12">
        <div class="row mb-5">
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
@endsection