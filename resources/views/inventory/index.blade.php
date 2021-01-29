@extends('layouts.admin')

@section('title', 'Inventories')

@section('content')

@if(auth()->user()->isSuperAdmin())
    <div class="row">
        <div class="col-lg-12">
            <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('inventories.export') }}">
                <i class="icon-xl la la-download"></i> Export
            </a>

            <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('inventories.importForm') }}">
                <i class="icon-xl la la-upload"></i> Import
            </a>
        </div>
    </div>
@endif

<div class="d-flex justify-content-end">
    <div>
        <Label>Sort by Quantity: </Label>
        <a href="{{ route('inventories.index', ['sort' => 'desc'])}}" style="color:black">
            Highest <i class="icon-xl la la-long-arrow-up"></i> |
        </a>
        <a href="{{ route('inventories.index', ['sort' => 'asc'])}}" style="color:black">
             Lowest <i class="icon-xl la la-long-arrow-down"></i>
        </a>
    </div>
</div>

{{-- Items Table --}}
<x-items-table 
    :items="$inventories" 
    :columns="['item:name', 'quantity']" 
    :actionLinks="['show']" 
    :showRouteName="'inventories.item'" 
    :showRouteParameters="['findColumns' => ['item_id', 'item:name']]"/>
{{-- Items Table --}}

@endsection


