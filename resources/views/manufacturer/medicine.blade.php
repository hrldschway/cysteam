@extends('layouts.admin')

@section('title', 'Attach Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manufacturers.index') }}" class="text-primary">Manufacturers</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Item</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$items" :parentModel="$manufacturer" :modelName="'Item'" :routeName="'manufacturers.attachItemStore'" :routeParameters="$manufacturer->id" :attachMode="'multiple'"/>

@endsection