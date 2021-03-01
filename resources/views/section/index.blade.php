@extends('layouts.admin')

@section('title', 'Sections')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Sections</a>
    </li>
@endsection

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$sections" :modelName="'Section'" :columns="['name']" :header="['routeText' => 'Create Section']"/>
{{-- Label Items table --}}

@endsection
