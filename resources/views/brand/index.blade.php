@extends('layouts.admin')

@section('title', 'Create Brand')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Brands</a>
    </li>
@endsection

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$brands" :modeName="'Brand'" :columns="['name']" :header="['routeText' => 'Create Brand']"/>
{{-- Label Items table --}}

@endsection
