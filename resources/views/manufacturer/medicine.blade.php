@extends('layouts.admin')

@section('title', 'Attach Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manufacturers.index') }}" class="text-muted">Manufacturers</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Attach Item</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$items" :parentModel="$manufacturer" :modelName="'Item'" :routeName="'manufacturers.attachItemStore'" :routeParameters="$manufacturer->id" :attachMode="'multiple'"/>

@endsection