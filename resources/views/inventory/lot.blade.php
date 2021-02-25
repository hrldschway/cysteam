@extends('layouts.admin')

@section('title', 'Attach Lot')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-muted">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.item', $inventory->item->id) }}" class="text-muted">
            {{ $inventory->item->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Lot</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$lots" :parentModel="$inventory" :modelName="'Lot'" :routeName="'inventories.attachLotStore'" :routeParameters="$inventory->id"/>

@endsection
