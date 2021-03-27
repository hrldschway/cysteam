@extends('layouts.admin')

@section('title', 'Attach Lot')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.item', $inventory->item->id) }}" class="text-primary">
            {{ $inventory->item->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Lot</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$lots" :parentModel="$inventory" :modelName="'Lot'" :routeName="'inventories.attachLotStore'" :routeParameters="$inventory->id"/>

@endsection
