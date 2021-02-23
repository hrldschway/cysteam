@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Shelves</a>
    </li>
@endsection

@section('content')
{{-- Items Table --}}
<x-items-table :items="$shelves" :modelName="'Shelve'" :columns="['name']" :header="['routeText' => 'Create Shelve']"/>
{{-- Items Table --}}
@endsection


