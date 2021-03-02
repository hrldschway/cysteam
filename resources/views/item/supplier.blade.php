@extends('layouts.admin')

@section('title', 'Attach Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-muted">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Supplier</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$suppliers" :parentModel="$item" :modelName="'Supplier'" :routeName="'items.attachSupplierStore'" :attachMode="'multiple'" :routeParameters="$item->id"/>

@endsection
