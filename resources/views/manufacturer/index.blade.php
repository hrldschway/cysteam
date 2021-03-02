@extends('layouts.admin')

@section('title', 'Manufacturers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Manufacturers</a>
    </li>
@endsection

@section('content')
    {{-- Items Table --}}
    <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']" :header="['routeText' => 'Create Manufacturer']"/>
    {{-- Items Table --}}
@endsection
