@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')

{{-- Purchase Orders Items table --}}
<x-items-table 
    :items="$purchaseOrders"
    :modelName="'PurchaseOrder'"
    :columns="['name', 'description']"
    :actionLinks="['checkout', 'show', 'edit', 'destroy']"
/>
{{-- Purchase Orders Items table --}}

@endsection
