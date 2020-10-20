@extends('layouts.admin')

@section('title', 'Attach Purchase Order')

@section('content')

<x-attach-form :items="$purchaseOrders" :parentModel="$supplier" :modelName="'PurchaseOrder'" :routeName="'suppliers.attachPurchaseOrderStore'" :attachMode="'multiple'" :routeParameters="$supplier->id"/>

@endsection
