@extends('layouts.admin')

@section('title', 'Attach Batch Delivery')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-muted">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Batch Delivery</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$batchDeliveries" :parentModel="$trucking" :modelName="'BatchDelivery'" :attachMode="'multiple'" :routeName="'truckings.attachBatchDeliveryStore'" :routeParameters="$trucking->id"/>
    
@endsection
