@extends('layouts.admin')

@section('title', 'Attach Purchase Order')

@section('content')

<x-attach-form :items="$purchaseOrders" :parentModel="$customer" :modelName="'PurchaseOrder'" :routeName="'customers.attachPurchaseOrderStore'" :attachMode="'multiple'" :routeParameters="$customer->id"/>

@endsection
