@extends('layouts.admin')

@section('title', 'Attach Waybill')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Waybill</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$waybills" :parentModel="$inventory" :modelName="'Waybill'" :routeName="'inventories.attachWaybillStore'" :routeParameters="$inventory->id"/>

@endsection
