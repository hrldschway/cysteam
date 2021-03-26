@extends('layouts.admin')

@section('title', 'Create Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Categories</a>
    </li>
@endsection

@section('content')

{{-- Category Items table --}}
<x-items-table :items="$categories" :modeName="'Category'" :columns="['name']" :header="['routeText' => 'Create Category']"/>
{{-- Category Items table --}}

@endsection
