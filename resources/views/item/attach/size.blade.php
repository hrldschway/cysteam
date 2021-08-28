@extends('layouts.admin')

@section('title', 'Attach Size')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">
            Size Details
        </a>
    </li>
    <li class="ml-2">
        <a class="text-muted">Attach Size</a>
    </li>
@endsection

@section('content')
    <x-attach-form :items="$sizes" :parentModel="$item" :modelName="'Size'" :attachMode="'multiple'" 
        :routeName="'items.attachSizeStore'" :routeParameters="$item->id"/>
@endsection
