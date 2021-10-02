@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
    <div>
        <div class="row">
            {{-- Items --}}
            <div class="col-xl-3">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            {{ number_format($totalCartItems->items, 2) }}
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            @if($totalCartItems->items > 1) Items @else Item @endif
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
                            {{ round($totalCartItems->quantity, 3) }}
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Quantity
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
                            @money($totalCartItems->cost_of_sales ?? 0, 'PHP')
                        </span>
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
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                            @money($totalCartItems->gross_profit ?? 0, 'PHP')
                        </span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                            Gross Profit
                        </span>
                    </div>
                </div>
            </div>
            {{-- Gross Profit --}}
        </div>

        @include('reports.charts.sales_chart')

        <div class="d-flex justify-content-end">
            <a class="btn btn-primary m-2 float-right" href="
            {{ route('reports.exportSalesByItem', 
                ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}
                ">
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
                            @if($cartItems->isNotEmpty())
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Item</th>
                                            <th>Quantity</th>
                                            <th>Item Price</th>
                                            <th>Item Cost</th>
                                            <th>Total Sales</th>
                                            <th>Cost of Sale</th>
                                            <th>Discount</th>
                                            <th>Gross Profit</th>
                                            <th></th>
                                        </tr>
                                    </thead>
    
                                    <tbody>
                                        @foreach($cartItems as $cartItem)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if ($cartItem->item->thumbnails()->isNotEmpty())
                                                            <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" 
                                                                style="height: 60px" alt="{{ $cartItem->item->name }} image.">
                                                        @else
                                                            <div class="symbol symbol-60 symbol-light-success">
                                                                <div class="symbol-label font-size-h5">
                                                                    {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                                </div>
                                                            </div>
                                                        @endif
    
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                                <a href="{{ route('items.show', $cartItem->item->id) }}">{{ $cartItem->item->name }}</a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $cartItem->quantity }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->item->vatable_price ?? 0, 'PHP') 
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->cost ?? 0, 'PHP') 
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money(applyTax($cartItem->price, true) 
                                                                    * $cartItem->quantity ?? 0, 'PHP') 
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->cost_of_sales ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->item_discount ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->gross_profit ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
    
                                                <td class="text-center">
                                                    <div class="d-inline-flex">
                                                        <a href="{{ route('reports.salesByItemDetails', ['item' => $cartItem->item->id, 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-sm btn-clean btn-icon">
                                                            <i class="la la-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
    
                            @if(method_exists($cartItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $cartItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
