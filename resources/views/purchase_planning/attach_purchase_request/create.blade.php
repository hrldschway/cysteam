@extends('layouts.admin')

@section('title', 'Attach Purchase Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchasePlannings.index') }}" class="text-primary">Purchase Planning</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}" class="text-primary">Purchase Planning Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Purchase Request</a>
    </li>
@endsection

@section('content')
    <x-attach-form :items="$purchaseRequests" :parentModel="$purchasePlanning" :modelName="'PurchaseRequest'" :attachMode="'multiple'" 
        :routeName="'purchasePlannings.attachPurchaseRequestStore'" :routeParameters="$purchasePlanning->id"/>
@endsection
