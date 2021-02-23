@extends('layouts.admin')

@section('title', 'Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Inventories</a>
    </li>
@endsection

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

{{-- Items Table --}}
<x-items-table 
    :items="$inventories" 
    :columns="['item:name', 'quantity']" 
    :actionLinks="['show']" 
    :header="['routeText' => 'Create Inventory']"
    :showRouteName="'inventories.item'" 
    :showRouteParameters="['findColumns' => ['item_id', 'item:name']]"/>
{{-- Items Table --}}

@endsection


