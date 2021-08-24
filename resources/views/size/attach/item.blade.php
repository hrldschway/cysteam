@extends('layouts.admin')

@section('title', 'Attach Size')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('sizes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sizes.show', $size->id) }}" class="text-primary">
            Size Details
        </a>
    </li>
    <li class="ml-2">
        <a class="text-muted">Attach Size</a>
    </li>
@endsection

@section('content')
    <x-attach-form :items="$items" :parentModel="$size" :modelName="'Item'" :attachMode="'multiple'" 
        :routeName="'sizes.attachItemStore'" :routeParameters="$size->id"/>
@endsection
