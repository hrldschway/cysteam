@extends('layouts.admin')

@section('title', 'Inventories of ' . $medicine->name)

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :listMode="'single'" :columns="['medicine:name', 'purchase_price', 'cost_price', 'medicine:item_price', 'quantity', 'trade_type', 'warehouse', 'purchase_date']" />
{{-- Items Table --}}

@endsection

