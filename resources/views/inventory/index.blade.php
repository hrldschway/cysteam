@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$inventories" :onlyColumns="['medicine', 'purchase_price', 'cost_price', 'item_price', 'quantity', 'trade_type', 'warehouse', 'purchase_date', 'state']" :relatedModelColumns="['name', 'item_price']"/>
{{-- Items Table --}}

@endsection


