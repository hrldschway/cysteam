@extends('layouts.admin')

@section('title', 'Attach Item to Label')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('labels.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Item</a>
    </li>
@endsection

@section('content')

<x-attach-form :items="$items" :parentModel="$label" :modelName="'Item'" :attachMode="'multiple'" :routeName="'labels.attachItemStore'" :routeParameters="$label->id"/>

@endsection
