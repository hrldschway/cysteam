@extends('layouts.admin')

@section('title', 'Create Warehouse')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Warehouses</a>
    </li>
@endsection

@section('content')
{{-- Items Table --}}
<x-items-table :items="$warehouses" :modelName="'Warehouse'" :columns="['name']" :header="['routeText' => 'Create Warehouse']"/>
{{-- Items Table --}}
@endsection


