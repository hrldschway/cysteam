@extends('layouts.admin')

@section('title', 'Attach Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('shelves.index') }}" class="text-muted">Shelves</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Inventory</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$inventories" :parentModel="$shelve" :modelName="'Inventory'" :routeName="'shelves.attachInventoryStore'" :routeParameters="$shelve->id"/>

@endsection
