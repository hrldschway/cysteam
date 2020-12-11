@extends('layouts.admin')

@section('title', 'Inventories')

@section('content')

{{-- Items Table --}}
<x-items-table 
    :items="$inventories" 
    :columns="['medicine:name', 'brand:name', 'quantity']" 
    :actionLinks="['show']" 
    :showRouteName="'inventories.medicine'" 
    :showRouteParameters="['findColumns' => ['medicine_id', 'medicine:name']]"/>
{{-- Items Table --}}

@endsection


