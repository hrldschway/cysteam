@extends('layouts.admin')

@section('title', 'Attach Modifier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">
            Item Details
        </a>
    </li>
    <li class="ml-2">
        <a class="text-muted">Attach Modifier</a>
    </li>
@endsection

@section('content')
    <x-attach-form :items="$modifiers" :parentModel="$item" :modelName="'Modifier'" :attachMode="'multiple'" 
        :routeName="'items.attachModifierStore'" :routeParameters="$item->id"/>
@endsection
