@extends('layouts.admin')

@section('title', 'Attach Purchase Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-muted">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Purchase Order</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$purchaseOrders" :parentModel="$supplier" :modelName="'PurchaseOrder'" :routeName="'suppliers.attachPurchaseOrderStore'" :attachMode="'multiple'" :routeParameters="$supplier->id"/>

@endsection
