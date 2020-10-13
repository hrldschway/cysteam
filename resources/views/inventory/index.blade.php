@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :columns="['medicine:name', 'quantity']" :actionLinks="['show']" :showLink="['route' => 'inventories.medicine', 'parameters' => 'medicine_id']"/>
{{-- Items Table --}}

@endsection


