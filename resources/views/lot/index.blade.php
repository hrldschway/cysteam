@extends('layouts.admin')

@section('title', 'Lots')

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Lots
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('lots.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>New Record
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        @if ($lots->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchLots" value="{{ request()->get('searchLots') }}" placeholder="Search for..."/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($lots->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Lot Number</th>
                                    <th>Expiration Date</th>
                                    <th>Days Remaining</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lots as $lot)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($lot->lot_number, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $lot->lot_number }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $lot->expiration_date }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{-- {{ dd($lot->expiration_date < Carbon\Carbon::now()) }}
                                                    Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now())) }} days. --}}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('lots.show', $lot->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('lots.edit', $lot->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                                <i class="la la-edit"></i> 
                                            </a>
                                        
                                            <form class="d-inline" action="{{ route('lots.destroy', $lot->id)}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon"
                                                    type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </td>
    
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
                {{-- <table class="table table-striped text-center">
                    <thead>
                        <tr>
                            <td>Item</td>
                            <td>Cost</td>
                            <td>Date</td>
                            <td>Reason</td>
                            <td>Add Stock</td>
                            <td>Total Stocks</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockAdjustments as $stockAdjustment)
                        <tr>
                            <td>{{ $stockAdjustment->inventory->medicine->name }}</td>
                            <td>{{ $stockAdjustment->cost }}</td>
                            <td>{{ $stockAdjustment->date }}</td>
                            <td>{{ $stockAdjustment->reason }}</td>
                            <td>{{ $stockAdjustment->add_stock }}</td>
                            <td>{{ $stockAdjustment->inventory->quantity }}</td>
                            <td>
                                <a href="{{ route('stock_adjustments.edit', $stockAdjustment->id) }}" class="btn btn-primary">Edit</a>
                                <a href="{{ route('stock_adjustments.show', $stockAdjustment->id) }}" class="btn btn-primary">Show</a>
                                <form class="d-inline" action="{{ route('stock_adjustments.destroy', $stockAdjustment->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center">
                    <h1>No Stock Adjustment</h1>
                    <a class="btn btn-primary" href="{{ route('stock_adjustments.create') }}">Add Stock Adjustment</a>
                </div>
            @endif --}}

    </div>
</div

@endsection
