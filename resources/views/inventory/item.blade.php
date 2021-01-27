@extends('layouts.admin')

@section('title', 'Inventories of ' . $item->name)

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :listMode="'single'" :columns="['item:name', 'brand:name', 'purchase_price', 'item:price', 'quantity', 'trade_type', 'warehouse:name', 'purchase_date']" />
{{-- Items Table --}}

@endsection

