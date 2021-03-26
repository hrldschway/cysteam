@extends('layouts.admin')

@section('title', 'Attach Shelve')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Shelve</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$shelves" :parentModel="$inventory" :modelName="'Shelve'" :attachMode="'multiple'" :routeName="'inventories.attachShelveStore'" :routeParameters="$inventory->id"/>

@endsection
