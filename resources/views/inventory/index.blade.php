@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :columns="['medicine:name', 'quantity']" :actionLinks="['show']" :showLink="['route' => 'inventories.filterByMedicine', 'parameters' => 'medicine:name']"/>
{{-- Items Table --}}

@endsection


