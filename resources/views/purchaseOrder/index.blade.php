@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')

{{-- Purchase Orders Items table --}}
<x-items-table 
    :items="$purchaseOrders"
    :modelName="'PurchaseOrder'"
    :columns="['name', 'description', 'state']"
    :actionLinks="['checkout', 'show', 'edit']"
/>
{{-- Purchase Orders Items table --}}

@endsection
