@extends('layouts.admin')

@section('title', 'Create Subinventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Sub Inventories</a>
    </li>
@endsection

@section('content')

{{-- Items table --}}
<x-items-table :items="$subInventories" :modelName="'SubInventory'" :columns="['name']" />
{{-- Items table --}}

@endsection
