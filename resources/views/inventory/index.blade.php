@extends('layouts.admin')

@section('title', 'Inventories')

@section('content')
<div class="d-flex justify-content-end">
    <form method="GET">
        <button class="btn btn-default" type="submit">
            <i class="icon-xl la la-sort" text-success mr-5> Sort by Quantity</i>
        </button>
    </form>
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


