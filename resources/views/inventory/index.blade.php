@extends('layouts.admin')

@section('title', 'Inventories')

@section('content')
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
    :columns="['medicine:name', 'brand:name', 'quantity']" 
    :actionLinks="['show']" 
    :showRouteName="'inventories.medicine'" 
    :showRouteParameters="['findColumns' => ['medicine_id', 'medicine:name']]"/>
{{-- Items Table --}}

@endsection


