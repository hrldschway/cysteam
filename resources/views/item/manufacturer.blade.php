@extends('layouts.admin')

@section('title', 'Attach Manufacturer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-muted">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Manufacturer</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$manufacturers" :attachMode="'multiple'" :parentModel="$item" :modelName="'Manufacturer'" :routeName="'items.attachManufacturerStore'" :routeParameters="$item->id"/>

@endsection
